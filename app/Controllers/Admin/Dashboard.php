<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        // Pastikan Anda punya filter 'auth' agar halaman ini aman
        // dan panggil view 'admin/dashboard'
        return view('admin/dashboard');
    }
}
