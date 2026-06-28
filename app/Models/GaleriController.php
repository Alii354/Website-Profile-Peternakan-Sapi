<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GaleriModel;

class GaleriController extends BaseController
{
    protected $galeriModel;

    public function __construct()
    {
        $this->galeriModel = new GaleriModel();
    }

    /**
     * Menampilkan halaman utama Kelola Galeri
     */
    public function index()
    {
        $data['gambar'] = $this->galeriModel->findAll();
        return view('admin/galeri/index', $data);
    }

    /**
     * Menampilkan form tambah gambar
     */
    public function create()
    {
        return view('admin/galeri/create');
    }

    /**
     * Menyimpan gambar baru
     */
    public function store()
    {
        $gambarFile = $this->request->getFile('gambar');
        $gambarNama = $gambarFile->getRandomName();
        $gambarFile->move('uploads/', $gambarNama); // Pastikan folder 'public/uploads/' ada

        $this->galeriModel->save([
            'judul'  => $this->request->getPost('judul'),
            'gambar' => $gambarNama,
        ]);

        return redirect()->to('/admin/galeri');
    }

    /**
     * Menghapus gambar
     */
    public function delete($id)
    {
        // Cari gambar di database
        $gambar = $this->galeriModel->find($id);

        // Hapus file fisik dari folder 'uploads'
        if ($gambar['gambar'] && file_exists('uploads/' . $gambar['gambar'])) {
            unlink('uploads/' . $gambar['gambar']);
        }

        // Hapus data dari database
        $this->galeriModel->delete($id);
        
        return redirect()->to('/admin/galeri');
    }
}
