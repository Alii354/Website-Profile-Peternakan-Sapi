<?php

namespace App\Models;

use CodeIgniter\Model;

class SapiModel extends Model
{
    protected $table            = 'sapi';
    protected $primaryKey       = 'id';
    
    // UPDATE: Menambahkan 'visibilitas' dan 'status_tersedia' agar bisa disimpan
    protected $allowedFields    = [
        'jenis_sapi', 
        'deskripsi', 
        'usia', 
        'bobot', 
        'harga', 
        'gambar', 
        'visibilitas', 
        'status_tersedia'
    ];
}