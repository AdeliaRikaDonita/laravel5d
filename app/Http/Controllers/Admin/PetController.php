<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    private function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:0|max:50',
            'gender' => 'required|in:Jantan,Betina',
            'description' => 'nullable|string',
            'status' => 'required|in:available,adopted',
        ];
    }

    public function index()
    {
        $pets = Pet::with('category')->latest()->paginate(10);

        return view('admin.pets.index', compact('pets'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.pets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Pet::create($request->validate($this->rules()));

        return redirect()->route('admin.pets.index')->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function edit(Pet $pet)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.pets.edit', compact('pet', 'categories'));
    }

    public function update(Request $request, Pet $pet)
    {
        $pet->update($request->validate($this->rules()));

        return redirect()->route('admin.pets.index')->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();

        return redirect()->route('admin.pets.index')->with('success', 'Data hewan berhasil dihapus.');
    }
}