<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Gunung;
use Illuminate\Support\Facades\Http;

class GunungController extends Controller
{
    public function index()
    {
        $gunungs = Gunung::where('is_popular', true)->get(); // tampilkan hanya populer di homepage
        return view('user.gunung.index', compact('gunungs'));
    }

    public function explore()
    {
        $gunungs = Gunung::all(); // semua gunung masuk explore
        return view('user.gunung.explore', compact('gunungs'));
    }

    public function show(Gunung $gunung)
    {
        $cuaca = '-';
        $suhu  = '-';

        if ($gunung->latitude && $gunung->longitude) {
            $apiKey = env('OPENWEATHER_API_KEY');

            try {
                $res = Http::get("https://api.openweathermap.org/data/2.5/weather", [
                    'lat' => $gunung->latitude,
                    'lon' => $gunung->longitude,
                    'appid' => $apiKey,
                    'units' => 'metric',
                    'lang' => 'id',
                ]);

                if ($res->ok()) {
                    $data  = $res->json();
                    $cuaca = $data['weather'][0]['description'] ?? '-';
                    $suhu  = $data['main']['temp'] ?? '-';
                }
            } catch (\Exception $e) {
                // abaikan error
            }
        }

        return view('user.gunung.show', compact('gunung', 'cuaca', 'suhu'));
    }
}
