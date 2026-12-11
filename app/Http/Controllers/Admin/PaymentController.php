<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with(['adoption.user', 'adoption.pet'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load('adoption.user', 'adoption.pet.category');

        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Payment $payment)
    {
        if ($payment->status !== 'waiting') {
            return back()->with('error', 'Pembayaran ini tidak sedang menunggu verifikasi.');
        }

        $payment->markPaid();

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Pembayaran diverifikasi. Hewan resmi berstatus diadopsi.');
    }

    public function reject(Request $request, Payment $payment)
    {
        if ($payment->status !== 'waiting') {
            return back()->with('error', 'Pembayaran ini tidak sedang menunggu verifikasi.');
        }

        $data = $request->validate([
            'note' => 'required|string|max:255',
        ], [], ['note' => 'alasan penolakan']);

        $payment->update(['status' => 'rejected', 'note' => $data['note']]);

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Bukti pembayaran ditolak. Pengaju bisa mengunggah ulang.');
    }
}