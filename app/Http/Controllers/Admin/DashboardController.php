<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adoption;
use App\Models\Category;
use App\Models\Pet;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pets' => Pet::count(),
            'available' => Pet::where('status', 'available')->count(),
            'categories' => Category::count(),
            'pending' => Adoption::where('status', 'pending')->count(),
            'users' => User::where('role', 'user')->count(),
        ];

        $latest = Adoption::with(['user', 'pet'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latest'));
    }
}