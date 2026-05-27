<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    public function index()
    {
        $restaurant = Auth::user()->restaurant;

        return view('owner.qr.index', compact('restaurant'));
    }

    public function download(int $id)
    {
        $restaurant = Restaurant::findOrFail($id);

        $data = route('restaurant.public', $restaurant->slug);

        $qr = QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($data);

        return response($qr)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="qr-' . $restaurant->slug . '.svg"');
    }
}
