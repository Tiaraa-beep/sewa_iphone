<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    $iphones = [
        'iphone13' => ['name' => 'iPhone 13', 'price' => 150000],
        'iphone14' => ['name' => 'iPhone 14', 'price' => 200000],
        'iphone15' => ['name' => 'iPhone 15', 'price' => 300000],
        'iphone16' => ['name' => 'iPhone 16 Pro', 'price' => 450000],
    ];

    $selectedDevice = $request->query('device');
    $days = $request->query('days', 1);
    $totalPrice = 0;
    $deviceName = '';

    if ($selectedDevice && array_key_exists($selectedDevice, $iphones)) {
        $deviceName = $iphones[$selectedDevice]['name'];
        $totalPrice = $iphones[$selectedDevice]['price'] * $days;
    }

    return view('welcome', compact('iphones', 'totalPrice', 'deviceName', 'days', 'selectedDevice'));
});