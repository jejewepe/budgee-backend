<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json([
            ['id' => 'mie', 'label' => 'Mie instan'],
            ['id' => 'beras', 'label' => 'Beras'],
            ['id' => 'telur', 'label' => 'Telur'],
            ['id' => 'gula', 'label' => 'Gula'],
            ['id' => 'ayam', 'label' => 'Daging ayam'],
            ['id' => 'sapi', 'label' => 'Daging sapi'],
        ]);
    }
}
