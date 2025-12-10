<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class LocationController extends Controller
{
    public function index()
    {
        return response()->json([
            ['val' => 'Apt Melati', 'info' => 'Rabu & Sabtu • 09.00–12.00 • Lobby Tower A'],
            ['val' => 'Apt Mawar',  'info' => 'Selasa & Jumat • 09.00–12.00 • Pos Satpam'],
            ['val' => 'Kosan Cendana', 'info' => 'Kamis • 16.00–19.00 • Parkiran depan'],
        ]);
    }
}
