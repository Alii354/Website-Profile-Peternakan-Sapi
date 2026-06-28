<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SapiModel;

class SapiController extends BaseController
{
    protected $sapiModel;

    public function __construct()
    {
        $this->sapiModel = new SapiModel();
    }

    public function index()
    {
        // Mengambil semua data (termasuk yang disembunyikan)
        // Nanti di View (index.php) yang akan membedakan visualnya
        $data['sapi'] = $this->sapiModel->findAll();
        return view('admin/sapi/index', $data);
    }

    public function create()
    {
        return view('admin/sapi/create');
    }

    public function store()
    {
        $gambarFile = $this->request->getFile('gambar');
        $gambarNama = $gambarFile->getRandomName();
        $gambarFile->move('uploads/', $gambarNama);

        // Update: Menambahkan 'visibilitas' dan 'status_tersedia'
        $this->sapiModel->save([
            'jenis_sapi'      => $this->request->getPost('jenis_sapi'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'usia'            => $this->request->getPost('usia'),
            'bobot'           => $this->request->getPost('bobot'),
            'harga'           => $this->request->getPost('harga'),
            'visibilitas'     => $this->request->getPost('visibilitas'),     // Baru
            'status_tersedia' => $this->request->getPost('status_tersedia'), // Baru
            'gambar'          => $gambarNama,
        ]);

        return redirect()->to('/admin/sapi')->with('message', 'Data sapi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['sapi'] = $this->sapiModel->find($id);
        return view('admin/sapi/edit', $data);
    }

    public function update($id)
    {
        $gambarFile = $this->request->getFile('gambar');
        $gambarLama = $this->request->getPost('gambar_lama');

        if ($gambarFile->getError() == 4) {
            $gambarNama = $gambarLama;
        } else {
            $gambarNama = $gambarFile->getRandomName();
            $gambarFile->move('uploads/', $gambarNama);
            if ($gambarLama && file_exists('uploads/' . $gambarLama)) {
                unlink('uploads/' . $gambarLama);
            }
        }
        
        // Update: Menambahkan 'visibilitas' dan 'status_tersedia'
        $this->sapiModel->update($id, [
            'jenis_sapi'      => $this->request->getPost('jenis_sapi'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'usia'            => $this->request->getPost('usia'),
            'bobot'           => $this->request->getPost('bobot'),
            'harga'           => $this->request->getPost('harga'),
            'visibilitas'     => $this->request->getPost('visibilitas'),     // Baru
            'status_tersedia' => $this->request->getPost('status_tersedia'), // Baru
            'gambar'          => $gambarNama,
        ]);

        return redirect()->to('/admin/sapi')->with('message', 'Data sapi berhasil diperbarui.');
    }

    // --- METHOD BARU: Toggle Visibilitas (Show/Hide) ---
    public function toggle_visibilitas($id)
    {
        $sapi = $this->sapiModel->find($id);
        
        if ($sapi) {
            // Jika 1 ubah jadi 0, jika 0 ubah jadi 1
            $newStatus = ($sapi['visibilitas'] == 1) ? 0 : 1;
            
            $this->sapiModel->update($id, ['visibilitas' => $newStatus]);
            
            $msg = $newStatus ? 'Data sapi ditampilkan kembali.' : 'Data sapi disembunyikan (Draft).';
            session()->setFlashdata('message', $msg);
        }

        return redirect()->to('/admin/sapi');
    }

    // --- METHOD BARU: Toggle Status Stok (Tersedia/Terjual) ---
    public function toggle_status($id)
    {
        $sapi = $this->sapiModel->find($id);

        if ($sapi) {
            // Jika 1 ubah jadi 0, jika 0 ubah jadi 1
            $newStatus = ($sapi['status_tersedia'] == 1) ? 0 : 1;
            
            $this->sapiModel->update($id, ['status_tersedia' => $newStatus]);

            $msg = $newStatus ? 'Status diubah menjadi TERSEDIA.' : 'Status diubah menjadi SUDAH TERJUAL.';
            session()->setFlashdata('message', $msg);
        }

        return redirect()->to('/admin/sapi');
    }

    // Method Delete Lama (Boleh tetap ada untuk jaga-jaga, meski tombolnya sudah diganti)
    public function delete($id)
    {
        $sapi = $this->sapiModel->find($id);
        if ($sapi['gambar'] && file_exists('uploads/' . $sapi['gambar'])) {
            unlink('uploads/' . $sapi['gambar']);
        }
        $this->sapiModel->delete($id);
        return redirect()->to('/admin/sapi')->with('message', 'Data sapi dihapus permanen.');
    }
}