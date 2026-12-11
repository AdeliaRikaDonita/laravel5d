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
            ->where('status', 'pending')
            ->exists();

        if ($sudah) {
            return back()->with('error', 'Kamu sudah mengajukan adopsi untuk hewan ini.');
        }

        $data = $request->validate([
            'reason' => 'required|string|min:10',
        ]);

        Adoption::create([
            'user_id' => auth()->id(),
            'pet_id' => $pet->id,
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('adoptions.mine')->with('success', 'Pengajuan adopsi berhasil dikirim. Tunggu persetujuan admin ya!');
    }

    public function mine()
    {
        $adoptions = Adoption::with('pet.category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('adoptions.mine', compact('adoptions'));
    }
}