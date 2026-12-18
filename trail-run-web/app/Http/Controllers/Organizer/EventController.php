<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index()
    {
        $organizer = auth()->user()->organizer;
        $events = Event::where('organizer_id', $organizer->id)
            ->with('categories')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('organizer.events.index', compact('events'));
    }

    public function create()
    {
        return view('organizer.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_event' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'alamat' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'banner' => 'nullable|image|max:5120',
            'kategori' => 'required|array|min:1',

            'kategori.*.nama_kategori' => 'required|string',
            'kategori.*.jarak' => 'required|string',
            'kategori.*.harga' => 'required|numeric|min:0',
            'kategori.*.kuota' => 'required|integer|min:1',
        ]);

        $organizer = auth()->user()->organizer;

        try {
            DB::beginTransaction();

            $bannerPath = null;
            if ($request->hasFile('banner')) {
                $bannerPath = $request->file('banner')->store('events', 'public');
            }

            $event = Event::create([
                'organizer_id' => $organizer->id,
                'nama_event' => $request->nama_event,
                'deskripsi' => $request->deskripsi,
                'banner' => $bannerPath,
                'lokasi' => $request->lokasi,
                'alamat' => $request->alamat,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'status' => 'draft',
            ]);

            foreach ($request->kategori as $cat) {
                EventCategory::create([
                    'event_id' => $event->id,
                    'nama_kategori' => $cat['nama_kategori'],
                    'jarak' => $cat['jarak'],
                    'harga' => $cat['harga'],
                    'kuota' => $cat['kuota'],
                    'kuota_tersedia' => $cat['kuota'],
                ]);
            }

            DB::commit();
            return redirect()->route('organizer.events.index')->with('success', 'Event berhasil dibuat! Menunggu approval admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat event: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Event $event)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $event);

        $event->load('categories');
        return view('organizer.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        \Illuminate\Support\Facades\Gate::authorize('update', $event);

        $request->validate([
            'nama_event' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'alamat' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'banner' => 'nullable|image|max:5120',
            'kategori' => 'nullable|array',
            'kategori.*.id' => 'nullable|integer',
            'kategori.*.nama_kategori' => 'required_with:kategori|string|max:100',
            'kategori.*.jarak' => 'required_with:kategori|string|max:50',
            'kategori.*.harga' => 'required_with:kategori|numeric|min:0',
            'kategori.*.kuota' => 'required_with:kategori|integer|min:1',
            'kategori.*.cut_off_time' => 'nullable|string|max:100',
            'kategori.*.elevation_gain' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request, $event) {
            $data = $request->only('nama_event', 'deskripsi', 'lokasi', 'alamat', 'tanggal_mulai', 'tanggal_selesai');

            if ($request->hasFile('banner')) {
                $data['banner'] = $request->file('banner')->store('events', 'public');
            }

            $event->update($data);

            if ($request->filled('kategori')) {
                foreach ($request->kategori as $catData) {
                    if (! empty($catData['id'])) {
                        $category = EventCategory::where('id', $catData['id'])
                            ->where('event_id', $event->id)
                            ->first();

                        if ($category) {
                            $delta = (int) $catData['kuota'] - (int) $category->kuota;
                            $newAvailable = max(0, (int) $category->kuota_tersedia + $delta);

                            $category->update([
                                'nama_kategori' => $catData['nama_kategori'],
                                'jarak' => $catData['jarak'],
                                'harga' => $catData['harga'],
                                'kuota' => $catData['kuota'],
                                'kuota_tersedia' => $newAvailable,
                                'cut_off_time' => $catData['cut_off_time'] ?? $category->cut_off_time,
                                'elevation_gain' => $catData['elevation_gain'] ?? $category->elevation_gain,
                            ]);
                        }
                    } else {
                        $newCatPayload = [
                            'event_id' => $event->id,
                            'nama_kategori' => $catData['nama_kategori'],
                            'jarak' => $catData['jarak'],
                            'harga' => $catData['harga'],
                            'kuota' => $catData['kuota'],
                            'kuota_tersedia' => $catData['kuota'],
                        ];

                        if (! empty($catData['cut_off_time'])) {
                            $newCatPayload['cut_off_time'] = $catData['cut_off_time'];
                        }
                        if (! empty($catData['elevation_gain'])) {
                            $newCatPayload['elevation_gain'] = $catData['elevation_gain'];
                        }

                        EventCategory::create($newCatPayload);
                    }
                }
            }
        });

        return redirect()->route('organizer.events.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        \Illuminate\Support\Facades\Gate::authorize('delete', $event);

        $event->delete();
        return redirect()->route('organizer.events.index')->with('success', 'Event berhasil dihapus.');
    }

    public function participants(Event $event)
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $event);

        $categoryIds = $event->categories()->pluck('id');
        $registrationsQuery = \App\Models\Registration::with('user', 'participant', 'eventCategory', 'payment', 'ticket')
            ->whereIn('event_category_id', $categoryIds);

        $registrations = (clone $registrationsQuery)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Calculate Jersey Summary
        $allRegistrations = (clone $registrationsQuery)->with('participant')->get();
        $jerseySummary = [
            'XS' => 0, 'S' => 0, 'M' => 0, 'L' => 0, 'XL' => 0, 'XXL' => 0
        ];
        foreach ($allRegistrations as $reg) {
            $size = strtoupper($reg->participant->ukuran_jersey ?? 'M');
            if (array_key_exists($size, $jerseySummary)) {
                $jerseySummary[$size]++;
            } else {
                $jerseySummary['M']++;
            }
        }

        return view('organizer.events.participants', compact('event', 'registrations', 'jerseySummary'));
    }

    public function exportParticipants(Event $event)
    {
        \Illuminate\Support\Facades\Gate::authorize('view', $event);

        $categoryIds = $event->categories()->pluck('id');
        $registrations = \App\Models\Registration::with(['user', 'participant', 'emergencyContact', 'eventCategory', 'ticket'])
            ->whereIn('event_category_id', $categoryIds)
            ->orderBy('created_at', 'desc')
            ->get();

        $fileName = 'Manifest_Peserta_' . \Illuminate\Support\Str::slug($event->nama_event) . '_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($registrations) {
            $file = fopen('php://output', 'w');
            fputs($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            fputcsv($file, [
                'No',
                'Kode Pendaftaran',
                'Nama Peserta',
                'Tanggal Lahir',
                'Jenis Kelamin',
                'No. Identitas',
                'No. HP',
                'Ukuran Jersey',
                'Kontak Darurat',
                'Hubungan Darurat',
                'No. HP Darurat',
                'Kategori',
                'Total Biaya',
                'Status Pembayaran',
                'Status Check-in',
                'Tanggal Daftar'
            ]);

            $no = 1;
            foreach ($registrations as $reg) {
                $p = $reg->participant;
                $e = $reg->emergencyContact;

                fputcsv($file, [
                    $no++,
                    $reg->kode_pendaftaran,
                    $p->nama_lengkap ?? $reg->user->name ?? '-',
                    $p->tanggal_lahir ?? '-',
                    $p->jenis_kelamin ?? '-',
                    "'" . ($p->no_identitas ?? '-'),
                    "'" . ($p->no_hp ?? '-'),
                    strtoupper($p->ukuran_jersey ?? '-'),
                    $e->nama ?? '-',
                    $e->hubungan ?? '-',
                    "'" . ($e->no_hp ?? '-'),
                    $reg->eventCategory->nama_kategori ?? '-',
                    $reg->total_harga,
                    strtoupper($reg->status),
                    optional($reg->ticket)->status === 'checked_in' ? 'CHECKED-IN' : 'BELUM CHECKIN',
                    $reg->created_at ? $reg->created_at->format('Y-m-d H:i:s') : '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
