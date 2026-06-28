<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GaleriModel;

class Galeri extends BaseController
{
    public function index()
    {
        $model = new GaleriModel();
        
        // Mengambil data dari database untuk ditampilkan ke user
        // Variabel 'koleksi' ini menggantikan array manual yang ada di view sebelumnya
        $data = [
            'koleksi' => $model->orderBy('id', 'DESC')->findAll()
        ];

        return view('pages/galeri', $data);
    }
}