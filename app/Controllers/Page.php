<?php

namespace App\Controllers;

class Page extends BaseController
{
    public function index()
    {
        // Baris ini memanggil view 'home.php'
        return view('pages/home');
    }

    public function profil()
    {
        return view('pages/profil');
    }

    public function galeri()
    {
        return view('pages/galeri');
    }

    public function kontak()
    {
        return view('pages/kontak');
    }
}
