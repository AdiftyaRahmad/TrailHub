<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Payment;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function registrations(Request $request)
    {
        $query = Registration::with('user', 'eventCategory.event', 'payment', 'participant');

        if ($request->has('search') && $request->search) {
            $query->where('kode_pendaftaran', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $registrations = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.registrations.index', compact('registrations'));
    }

    public function transactions(Request $request)
    {
        $query = Payment::with('registration.user', 'registration.eventCategory.event');

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.transactions.index', compact('transactions'));
    }
}
