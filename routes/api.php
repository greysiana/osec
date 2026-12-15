<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/jenjang-pendidikan', function(){
    return response()->json([
        ['id' => 1, 'name' => 'Paket A'],
        ['id' => 2, 'name' => 'SDLB'],
        ['id' => 3, 'name' => 'SD'],
        ['id' => 4, 'name' => 'MI'],
        ['id' => 5, 'name' => 'Paket B'],
        ['id' => 6, 'name' => 'SMP'],
        ['id' => 7, 'name' => 'MTs'],
        ['id' => 8, 'name' => 'Paket C'],
        ['id' => 9, 'name' => 'SMA'],
        ['id' => 10, 'name' => 'MA'],
        ['id' => 11, 'name' => 'SMK'],
        ['id' => 12, 'name' => 'D1/D2'],
        ['id' => 13, 'name' => 'D3'],
        ['id' => 14, 'name' => 'D4'],
        ['id' => 15, 'name' => 'S1'],
        ['id' => 16, 'name' => 'Profesi'],
        ['id' => 17, 'name' => 'S2'],
        ['id' => 18, 'name' => 'S3'],
    ]);
});