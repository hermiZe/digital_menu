<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\MenuItem;
use App\Models\QrScan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalOwners'        => User::where('role', 'owner')->count(),
            'totalRestaurants'   => Restaurant::count(),
            'totalMenuItems'     => MenuItem::count(),
            'activeRestaurants'  => Restaurant::where('is_active', true)->count(),
            'inactiveRestaurants' => Restaurant::where('is_active', false)->count(),
            'totalScansToday'     => QrScan::where('scanned_date', now()->toDateString())->count(),
            'totalScansAllTime'   => QrScan::count(),
            'recentOwners'       => User::where('role', 'owner')
                ->latest()
                ->take(5)
                ->get(),
            'recentRestaurants'  => Restaurant::with('user')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
