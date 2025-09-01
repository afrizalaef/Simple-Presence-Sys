<?php

namespace App\Controllers\Pejabat;

use App\Controllers\BaseController;
use App\Models\KetidakhadiranModel;
use App\Models\PegawaiModel;
use App\Models\PresensiModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index()
    {
        $pegawai_model = new PegawaiModel();
        $presensi_model = new PresensiModel();
        $ketidakhadiran = new KetidakhadiranModel();

        $data = [
            'title' => 'Homepage',
            // 'total_pegawai' => $pegawai_model->countAllResults(),
            // 'total_hadir' => $presensi_model->where('tanggal_masuk', date('Y-m-d'))->countAllResults(),
            // 'ketidakhadiran' => $ketidakhadiran->where('tanggal', date('Y-m-d'))->countAllResults(),
        ];
        return view('pejabat/home', $data); //ambil data diatas
    }
}
