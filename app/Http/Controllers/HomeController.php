<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Category;
use App\Models\Pet;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $pets = Pet::with('category')
            ->where('status', 'available')
            ->when($request->category, function ($query, $slug) {
                $query->whereHas('category', fn ($c) => $c->where('slug', $slug));
            })
            ->when($request->q, function ($query, $keyword) {
                $query->where('name', 'like', '%' . $keyword . '%');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('home', compact('categories', 'pets'));
    }

    public function show(Pet $pet)
    {
        $pet->load('category');

        $sudahMengajukan = auth()->check()
            && Adoption::where('user_id', auth()->id())
                ->where('pet_id', $pet->id)
                ->whereIn('status', ['pending', 'approved'])
                ->exists();

        $sedangDiproses = Adoption::where('pet_id', $pet->id)
            ->where('status', 'approved')
            ->exists();

        return view('pets.show', compact('pet', 'sudahMengajukan', 'sedangDiproses'));
    }
}