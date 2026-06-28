<?php

namespace App\Controllers;

use App\Models\SapiModel;

class Katalog extends BaseController
{
    public function index()
    {
        $sapiModel = new SapiModel();

        // PERBAIKAN:
        // Menambahkan .where('visibilitas', 1)
        // Ini akan menyaring data agar sapi yang statusnya "Draft/Hidden" (0) tidak ikut terambil.
        $data['sapi'] = $sapiModel->where('visibilitas', 1)
                                  ->orderBy('id', 'DESC')
                                  ->findAll();

        return view('pages/katalog', $data);
    }
}