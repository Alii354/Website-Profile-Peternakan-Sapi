<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * This is the "penjaga" (guard) kita.
     * Fungsi ini akan berjalan SEBELUM controller admin manapun diakses.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah session 'admin_login' TIDAK ada
        if (! session()->get('admin_login')) {
            // Jika tidak ada (belum login), paksa kembali ke halaman login.
            return redirect()->to(site_url('admin/login'));
        }
    }

    //--------------------------------------------------------------------

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Kita tidak perlu melakukan apa-apa setelah halaman dimuat.
    }
}
