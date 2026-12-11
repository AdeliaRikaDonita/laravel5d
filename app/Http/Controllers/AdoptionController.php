<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Pet;
use Illuminate\Http\Request;

class AdoptionController extends Controller
{
    public function store(Request $request, Pet $pet)
    {
        if ($pet->status !== 'available') {
            return back()->with('error', 'Maaf, hewan ini sudah diadopsi.');
        }

        $sudah = Adoption::where('user_id', auth()->id())
            ->where('pet_id', $pet->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($sudah) {
            return back()->with('error', 'Kamu sudah mengajukan adopsi untuk hewan ini.');
        }

        $diproses = Adoption::where('pet_id', $pet->id)->where('status', 'approved')->exists();

        if ($diproses) {
            return back()->with('error', 'Hewan ini sedang dalam proses adopsi oleh pengaju lain.');
        }

        $data = $request->validate([
            'reason' => 'required|string|min:10|max:1000',
        ], [], ['reason' => 'alasan adopsi']);

        Adoption::create([
            'user_id' => auth()->id(),
            'pet_id' => $pet->id,
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('adoptions.mine')->with('success', 'Pengajuan adopsi berhasil dikirim. Tunggu persetujuan admin ya.');
    }

    public function mine()
    {
        $adoptions = Adoption::with(['pet.category', 'payment'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('adoptions.mine', compact('adoptions'));
    }
}