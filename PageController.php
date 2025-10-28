<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['title' => 'Beranda']);
    }

    public function products()
    {
        return view('products', ['title' => 'Produk']);
    }

    public function about()
    {
        return view('about', ['title' => 'Tentang Kami']);
    }

    public function contact()
    {
        return view('contact', ['title' => 'Kontak']);
    }

    public function cart()
    {
        return view('cart', ['title' => 'Keranjang']);
    }
}
