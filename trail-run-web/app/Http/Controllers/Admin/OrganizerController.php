<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organizer;
use Illuminate\Http\Request;

class OrganizerController extends Controller
{
    public function index(Request $request)
    {
        $query = Organizer::with('user');

        if ($request->has('search') && $request->search) {
            $query->where('nama_organizer', 'like', '%' . $request->search . '%');
        }

        $organizers = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.organizers.index', compact('organizers'));
    }

    public function approve(Organizer $organizer)
    {
        $organizer->update(['status' => 'active']);
        return back()->with('success', 'Organizer "' . $organizer->nama_organizer . '" berhasil di-approve.');
    }

    public function reject(Organizer $organizer)
    {
        $organizer->update(['status' => 'inactive']);
        return back()->with('success', 'Organizer "' . $organizer->nama_organizer . '" ditolak.');
    }

    public function destroy(Organizer $organizer)
    {
        $organizer->user->delete();
        return redirect()->route('admin.organizers.index')->with('success', 'Organizer berhasil dihapus.');
    }
}
