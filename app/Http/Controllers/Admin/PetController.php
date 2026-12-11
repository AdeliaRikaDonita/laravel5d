<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'price' => 'required|integer|min:0|max:100000000',
            'status' => 'required|in:available,adopted',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function attributes(): array
    {
        return [
            'category_id' => 'kategori',
            'name' => 'nama hewan',
            'age' => 'umur',
            'gender' => 'jenis kelamin',
            'description' => 'deskripsi',
            'price' => 'biaya adopsi',
            'status' => 'status',
            'image' => 'foto',
        ];
    }

    public function index(Request $request)
    {
        $pets = Pet::with('category')
            ->when($request->q, fn ($q, $kw) => $q->where('name', 'like', '%' . $kw . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pets.index', compact('pets'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.pets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), [], $this->attributes());
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('pets', 'public');
        }

        Pet::create($data);

        return redirect()->route('admin.pets.index')->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function edit(Pet $pet)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.pets.edit', compact('pet', 'categories'));
    }

    public function update(Request $request, Pet $pet)
    {
        $data = $request->validate($this->rules(), [], $this->attributes());
        unset($data['image']);

        if ($request->hasFile('image')) {
            if ($pet->image) {
                Storage::disk('public')->delete($pet->image);
            }
            $data['image'] = $request->file('image')->store('pets', 'public');
        } elseif ($request->boolean('remove_image') && $pet->image) {
            Storage::disk('public')->delete($pet->image);
            $data['image'] = null;
        }

        $pet->update($data);

        return redirect()->route('admin.pets.index')->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();

        return redirect()->route('admin.pets.index')->with('success', 'Data hewan berhasil dihapus.');
    }
}