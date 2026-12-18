<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Officer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OfficerController extends Controller
{
    public function index()
    {
        $organizer = auth()->user()->organizer;
        $officers = Officer::with('user')->where('organizer_id', $organizer->id)->get();
        return view('organizer.officers.index', compact('officers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $organizer = auth()->user()->organizer;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'officer',
            'status' => 'active',
        ]);

        Officer::create([
            'organizer_id' => $organizer->id,
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'Petugas check-in berhasil ditambahkan.');
    }

    public function destroy(Officer $officer)
    {
        $organizer = auth()->user()->organizer;

        if (!$organizer || $officer->organizer_id !== $organizer->id) {
            abort(403, 'Akses Ditolak. Anda tidak berhak menghapus petugas milik organizer lain.');
        }

        if ($officer->user) {
            $officer->user->delete();
        }
        $officer->delete();

        return back()->with('success', 'Petugas check-in berhasil dihapus.');
    }
}
