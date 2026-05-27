<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Restaurant;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOwners      = User::where('role', 'owner')->count();
        $totalRestaurants = Restaurant::count();

        return view('admin.dashboard', compact(
            'totalOwners',
            'totalRestaurants'
        ));
    }
}
