<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    private function authorizePayment(Payment $payment): void
    {
        $payment->loadMissing('adoption.pet.category', 'adoption.user');

        abort_unless(
            auth()->user()->role === 'admin' || $payment->adoption->user_id === auth()->id(),
            403
        );
    }

    public function show(Payment $payment)
    {
        $this->authorizePayment($payment);

        return view('payments.show', compact('payment'));
    }

    public function uploadProof(Request $request, Payment $payment)
    {
        $this->authorizePayment($payment);
        abort_unless($payment->adoption->user_id === auth()->id(), 403);

        if (!in_array($payment->status, ['unpaid', 'rejected'])) {
            return back()->with('error', 'Pembayaran ini tidak bisa diubah lagi.');
        }

        $data = $request->validate([
            'method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [], [
            'method' => 'metode pembayaran',
            'proof' => 'bukti transfer',
        ]);

        if ($payment->proof) {
            Storage::disk('public')->delete($payment->proof);
        }

        $payment->update([
            'method' => $data['method'],
            'proof' => $request->file('proof')->store('payments', 'public'),
            'status' => 'waiting',
            'note' => null,
        ]);

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Bukti pembayaran terkirim. Admin akan memverifikasinya.');
    }

    public function invoice(Payment $payment)
    {
        $this->authorizePayment($payment);

        return view('payments.invoice', compact('payment'));
    }
}