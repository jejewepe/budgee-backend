<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            // mie
            ['id'=>'mie_a','cat'=>'mie','name'=>'Mie Instan - A','unit'=>'pcs','qtyUnit'=>1,'store'=>'Grosir Indah','price'=>3200,'quality'=>6],
            ['id'=>'mie_b','cat'=>'mie','name'=>'Mie Instan - B','unit'=>'pcs','qtyUnit'=>1,'store'=>'Sembako Bu Tini','price'=>3000,'quality'=>5],

            // beras
            ['id'=>'beras_a','cat'=>'beras','name'=>'Beras Medium 1kg','unit'=>'kg','qtyUnit'=>1,'store'=>'Grosir Indah','price'=>17000,'quality'=>6],
            ['id'=>'beras_b','cat'=>'beras','name'=>'Beras Premium 1kg','unit'=>'kg','qtyUnit'=>1,'store'=>'Toko Beras Subur','price'=>19500,'quality'=>8],

            // telur
            ['id'=>'telur_a','cat'=>'telur','name'=>'Telur Ayam 1 lusin','unit'=>'lusin','qtyUnit'=>1,'store'=>'Grosir Indah','price'=>36000,'quality'=>6],
            ['id'=>'telur_b','cat'=>'telur','name'=>'Telur Kampung 1 lusin','unit'=>'lusin','qtyUnit'=>1,'store'=>'Peternak Sukses','price'=>54000,'quality'=>8],

            // gula
            ['id'=>'gula_a','cat'=>'gula','name'=>'Gula 1kg','unit'=>'kg','qtyUnit'=>1,'store'=>'Sembako Bu Tini','price'=>17000,'quality'=>6],
            ['id'=>'gula_b','cat'=>'gula','name'=>'Gula Premium 1kg','unit'=>'kg','qtyUnit'=>1,'store'=>'Grosir Indah','price'=>18500,'quality'=>7],

            // ayam
            ['id'=>'ayam_a','cat'=>'ayam','name'=>'Daging Ayam 1kg','unit'=>'kg','qtyUnit'=>1,'store'=>'Toko Daging Sehat','price'=>39000,'quality'=>6],
            ['id'=>'ayam_b','cat'=>'ayam','name'=>'Daging Ayam Fillet 1kg','unit'=>'kg','qtyUnit'=>1,'store'=>'RPH Prima','price'=>46000,'quality'=>8],

            // sapi
            ['id'=>'sapi_a','cat'=>'sapi','name'=>'Daging Sapi 0.25kg','unit'=>'kg','qtyUnit'=>0.25,'store'=>'Toko Daging Sehat','price'=>30000,'quality'=>6],
            ['id'=>'sapi_b','cat'=>'sapi','name'=>'Daging Sapi Premium 0.25kg','unit'=>'kg','qtyUnit'=>0.25,'store'=>'RPH Prima','price'=>36000,'quality'=>8],
        ]);
    }
}
