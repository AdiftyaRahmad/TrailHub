<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('organizer.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_organizer' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kontak' => 'required|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();

        if ($user->organizer) {
            return back()->with('error', 'Anda sudah terdaftar sebagai organizer.');
        }

        try {
            DB::beginTransaction();

            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('organizers', 'public');
            }

            Organizer::create([
                'user_id' => $user->id,
                'nama_organizer' => $request->nama_organizer,
                'logo' => $logoPath,
                'deskripsi' => $request->deskripsi,
                'kontak' => $request->kontak,
                'status' => 'pending',
            ]);

            $user->update(['role' => 'organizer']);

            DB::commit();
            return redirect()->route('organizer.dashboard')->with('success', 'Pendaftaran organizer berhasil! Menunggu approval admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mendaftar sebagai organizer.')->withInput();
        }
    }
}
