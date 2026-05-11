<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use BaconQrCode\Renderer\ImageRenderer;
// use BaconQrCode\Renderer\Image\GdImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use BaconQrCode\Renderer\Image\ImageBackEndInterface;


class QrController extends Controller
{
    public function index()
    {
        $restaurant = auth::user()->restaurant;

        return view('owner.qr.index', compact('restaurant'));
    }



    public function download(int $id)
    {
        $data = url("/menu/$id");

        $qr = QrCode::format('png')
            ->size(300)
            ->errorCorrection('H')
            ->generate($data);

        return response($qr)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="qr.png"');
    }
}
