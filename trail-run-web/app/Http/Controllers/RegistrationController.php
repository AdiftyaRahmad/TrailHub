<?php

namespace App\Http\Controllers;

use App\Models\EventCategory;
use App\Models\Registration;
use App\Models\Participant;
use App\Models\EmergencyContact;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk melakukan pendaftaran.');
        }

        $request->validate([
            'event_category_id' => 'required|exists:event_categories,id',
            'nama_lengkap' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'no_identitas' => 'required|string',
            'no_hp' => 'required|string',
            'ukuran_jersey' => 'required|in:S,M,L,XL,XXL',
            'golongan_darah' => 'nullable|string',
            'pengalaman_trail' => 'nullable|string',
            'riwayat_penyakit' => 'nullable|string',
            'catatan_medis' => 'nullable|string',
            'alamat' => 'nullable|string',
            'nama_darurat' => 'required|string',
            'hubungan_darurat' => 'required|string',
            'no_hp_darurat' => 'required|string',
        ]);

        try {
            $registration = DB::transaction(function () use ($request) {
                // Lock category row for update to prevent race conditions
                $category = EventCategory::where('id', $request->event_category_id)
                    ->lockForUpdate()
                    ->first();

                if (!$category) {
                    throw new \Exception('Kategori event tidak ditemukan.');
                }

                if ($category->kuota_tersedia <= 0) {
                    throw new \Exception('Kuota kategori ini sudah penuh.');
                }

                // Check existing active registration for same category
                $existingActive = Registration::where('user_id', auth()->id())
                    ->where('event_category_id', $category->id)
                    ->whereIn('status', ['pending', 'paid'])
                    ->first();

                if ($existingActive) {
                    if ($existingActive->status === 'paid') {
                        throw new \Exception('Anda sudah terdaftar dan lunas di kategori ini.');
                    }
                    if ($existingActive->status === 'pending' && $existingActive->payment_deadline && $existingActive->payment_deadline->isFuture()) {
                        return $existingActive;
                    }
                }

                // Reserve quota
                $category->decrement('kuota_tersedia');

                $biayaTiket = $category->harga;
                $biayaLayanan = 10000; // Platform Commission / Service Fee Rp 10.000

                // Create registration with 1 hour payment window
                $reg = Registration::create([
                    'user_id' => auth()->id(),
                    'event_category_id' => $category->id,
                    'kode_pendaftaran' => 'REG-' . strtoupper(Str::random(8)),
                    'biaya_tiket' => $biayaTiket,
                    'biaya_layanan' => $biayaLayanan,
                    'total_harga' => $biayaTiket + $biayaLayanan,
                    'status' => 'pending',
                    'payment_deadline' => now()->addHour(),
                    'tanggal_daftar' => now(),
                ]);

                Participant::create([
                    'registration_id' => $reg->id,
                    'nama_lengkap' => $request->nama_lengkap,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'no_identitas' => $request->no_identitas,
                    'no_hp' => $request->no_hp,
                    'ukuran_jersey' => $request->ukuran_jersey,
                    'golongan_darah' => $request->golongan_darah,
                    'pengalaman_trail' => $request->pengalaman_trail,
                    'riwayat_penyakit' => $request->riwayat_penyakit,
                    'catatan_medis' => $request->catatan_medis,
                    'alamat' => $request->alamat,
                ]);

                EmergencyContact::create([
                    'registration_id' => $reg->id,
                    'nama' => $request->nama_darurat,
                    'hubungan' => $request->hubungan_darurat,
                    'no_hp' => $request->no_hp_darurat,
                ]);

                return $reg;
            });

            // Dispatch notification email for pending registration
            \App\Jobs\SendRegistrationPendingEmailJob::dispatch($registration->id);

            return redirect()->route('checkout.show', $registration->kode_pendaftaran);
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat pendaftaran: ' . $e->getMessage())->withInput();
        }
    }
}
