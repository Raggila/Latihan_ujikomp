<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $produk = Produk::with('jenis')->get(); // Ambil semua produk beserta jenisnya
        return view('home.index', compact('produk'));
    }
}
