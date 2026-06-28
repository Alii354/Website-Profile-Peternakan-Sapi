<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Login extends BaseController
{
    /**
     * Menampilkan Halaman Login bertema hijau
     *
     */
    public function index()
    {
        // Jika session sudah ada, langsung arahkan ke dashboard
        if (session()->get('admin_login')) {
            return redirect()->to('/admin/dashboard');
        }
        return view('admin/login');
    }

    /**
     * Proses Autentikasi Login dengan verifikasi Hash
     *
     */
    public function process()
    {
        $adminModel = new AdminModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $admin = $adminModel->getAdmin($username);

        // Memeriksa keberadaan admin dan memverifikasi password hash
        if ($admin && password_verify($password, $admin['password'])) {
            $sessionData = [
                'admin_login' => true,
                'admin_username' => $admin['username'],
            ];
            session()->set($sessionData);
            return redirect()->to('/admin/dashboard');
        } else {
            // Mengirim pesan error ke halaman login bertema hijau
            session()->setFlashdata('error', 'Username atau password salah!');
            return redirect()->to('/admin/login');
        }
    }

    /**
     * Menampilkan Halaman Registrasi Admin Baru
     *
     */
    public function register()
    {
        // Halaman ini diakses melalui tombol "Tambah Admin Baru" di login.php
        return view('admin/register');
    }

    /**
     * Proses Simpan Admin Baru ke Database dengan enkripsi Hash
     *
     */
    public function save_register()
    {
        $adminModel = new AdminModel();
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validasi input wajib
        if (empty($username) || empty($password)) {
            session()->setFlashdata('error', 'Username dan Password tidak boleh kosong!');
            return redirect()->to('/admin/register');
        }

        // Menyimpan data dengan password yang di-hash agar bisa dibaca password_verify
        $adminModel->save([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        // Memberikan feedback sukses untuk ditampilkan di alert login.php
        session()->setFlashdata('success', 'Admin baru berhasil didaftarkan! Silakan login.');
        return redirect()->to('/admin/login');
    }

    /**
     * Proses Logout Admin
     *
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}