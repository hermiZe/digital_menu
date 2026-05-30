<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\QrScan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user       = Auth::user();
        $restaurant = $user->restaurant;

        // QR scan data — last 7 days
        $scanData = [];
        if ($restaurant) {
            $scans = QrScan::where('restaurant_id', $restaurant->id)
                ->where('scanned_date', '>=', now()->subDays(6)->toDateString())
                ->selectRaw('scanned_date, COUNT(*) as count')
                ->groupBy('scanned_date')
                ->orderBy('scanned_date')
                ->get()
                ->keyBy('scanned_date');

            // Build last 7 days including days with 0 scans
            for ($i = 6; $i >= 0; $i--) {
                $date           = now()->subDays($i)->toDateString();
                $label          = now()->subDays($i)->format('M d');
                $scanData[]     = [
                    'date'  => $label,
                    'count' => $scans->has($date)
                        ? $scans[$date]->count
                        : 0,
                ];
            }
        }

        return view('owner.dashboard', [
            'restaurant'          => $restaurant,
            'hasRestaurant'       => (bool) $restaurant,

            'categoriesCount'     => $restaurant
                ? $restaurant->categories()->count()
                : 0,

            'menuItemsCount'      => $restaurant
                ? $restaurant->menuItems()->count()
                : 0,

            'availableItemsCount' => $restaurant
                ? $restaurant->menuItems()
                ->where('is_available', true)->count()
                : 0,

            'totalScans'          => $restaurant
                ? QrScan::where('restaurant_id', $restaurant->id)->count()
                : 0,

            'todayScans'          => $restaurant
                ? QrScan::where('restaurant_id', $restaurant->id)
                ->where('scanned_date', now()->toDateString())
                ->count()
                : 0,

            'recentMenuItems'     => $restaurant
                ? $restaurant->menuItems()
                ->with('category')
                ->latest()
                ->take(5)
                ->get()
                : collect(),

            'recentCategories'    => $restaurant
                ? $restaurant->categories()
                ->withCount('menuItems')
                ->latest()
                ->take(5)
                ->get()
                : collect(),

            'scanData'            => $scanData,
        ]);
    }
}
