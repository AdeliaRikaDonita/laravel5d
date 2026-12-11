<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adoption;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Pet;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pets' => Pet::count(),
            'available' => Pet::where('status', 'available')->count(),
            'adopted' => Pet::where('status', 'adopted')->count(),
            'categories' => Category::count(),
            'pending' => Adoption::where('status', 'pending')->count(),
            'waiting' => Payment::where('status', 'waiting')->count(),
            'users' => User::where('role', 'user')->count(),
            'revenue' => Payment::where('status', 'paid')->sum('amount'),
        ];

        $latest = Adoption::with(['user', 'pet', 'payment'])->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'latest'));
    }
}