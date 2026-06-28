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

    public function index()
    {
        $data = [
            // Mengambil data dari database urut dari yang terbaru
            'gambar' => $this->galeriModel->orderBy('id', 'DESC')->findAll()
        ];
        return view('admin/galeri/index', $data);
    }

    public function create()
    {
        return view('admin/galeri/create');
    }

    public function store()
    {
        // 1. Validasi Input
        if (!$this->validate([
            'judul' => 'required',
            'gambar' => [
                'rules' => 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]|max_size[gambar,2048]',
                'errors' => [
                    'uploaded' => 'Pilih gambar terlebih dahulu',
                    'is_image' => 'File bukan gambar',
                    'mime_in' => 'Format harus JPG/PNG',
                    'max_size' => 'Maksimal 2MB'
                ]
            ]
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Upload File
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $fileGambar->getRandomName(); // Generate nama acak
        
        // Pindah ke folder public/uploads
        $fileGambar->move('uploads', $namaGambar);

        // 3. Simpan ke Database
        $this->galeriModel->save([
            'judul'  => $this->request->getPost('judul'),
            'gambar' => $namaGambar
        ]);

        return redirect()->to('admin/galeri')->with('success', 'Gambar berhasil ditambahkan!');
    }

    public function delete($id)
    {
        $data = $this->galeriModel->find($id);

        if ($data) {
            // Hapus file fisik di folder uploads
            if (file_exists('uploads/' . $data['gambar'])) {
                unlink('uploads/' . $data['gambar']);
            }
            // Hapus data dari database
            $this->galeriModel->delete($id);
            return redirect()->to('admin/galeri')->with('success', 'Gambar berhasil dihapus.');
        }

        return redirect()->to('admin/galeri')->with('error', 'Data tidak ditemukan.');
    }
}