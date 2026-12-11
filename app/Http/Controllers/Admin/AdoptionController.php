<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adoption;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdoptionController extends Controller
{
    public function index(Request $request)
    {
        $adoptions = Adoption::with(['user', 'pet.category', 'payment'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.adoptions.index', compact('adoptions'));
    }

    public function approve(Adoption $adoption)
    {
        if ($adoption->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $pet = $adoption->pet;

        if ($pet->status !== 'available') {
            return back()->with('error', 'Hewan ini sudah tidak tersedia.');
        }

        if (Adoption::where('pet_id', $pet->id)->where('status', 'approved')->exists()) {
            return back()->with('error', 'Sudah ada pengajuan lain yang disetujui untuk hewan ini.');
        }

        DB::transaction(function () use ($adoption, $pet) {
            $adoption->update(['status' => 'approved']);

            $payment = Payment::create([
                'adoption_id' => $adoption->id,
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . str_pad($adoption->id, 4, '0', STR_PAD_LEFT),
                'amount' => $pet->price,
                'status' => 'unpaid',
            ]);

            // Adopsi gratis langsung dianggap selesai
            if ($pet->price <= 0) {
                $payment->markPaid();
            }
        });

        return back()->with('success', 'Pengajuan disetujui. Tagihan dibuat untuk pengaju.');
    }

    public function reject(Adoption $adoption)
    {
        if ($adoption->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $adoption->update(['status' => 'rejected']);

        return back()->with('success', 'Pengajuan ditolak.');
    }
}