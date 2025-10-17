<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KetidakhadiranModel;
use App\Models\PegawaiModel;
use App\Models\PresensiModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index()
    {
        date_default_timezone_set('Asia/Jakarta'); ## Graph Table Stuff ##
        $pegawai_model = new PegawaiModel();
        $presensi_model = new PresensiModel();
        $ketidakhadiran = new KetidakhadiranModel();

        // ✅ Get current admin's pegawai info from session
        $id_pegawai = session()->get('id_pegawai');
        $pegawai = $pegawai_model->where('id', $id_pegawai)->first();

        // ✅ Safeguard: redirect if no pegawai found
        if (!$pegawai) {
            session()->setFlashdata('error', 'Data pegawai tidak ditemukan.');
            return redirect()->to(base_url('login'));
        }

        $data = [
            'title' => 'Homepage',
            'pegawai' => $pegawai,
            'total_pegawai' => $pegawai_model->countAllResults(),
            'total_hadir' => $presensi_model->where('tanggal_masuk', date('Y-m-d'))->countAllResults(),
            'ketidakhadiran' => $ketidakhadiran->where('tanggal', date('Y-m-d'))->countAllResults(),
        ];
        return view('admin/home', $data);
    }
}
