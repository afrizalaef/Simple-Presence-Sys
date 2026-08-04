<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\AbsenceModel;

// CURRENTLY UNUSED CONTROLLER
class Ketidakhadiran extends BaseController
{
    public function index()
    {
        $ketidakhadiranModel = new AbsenceModel();

        $data = [
            'title' => 'Ketidakhadiran',
            'ketidakhadiran' => $ketidakhadiranModel->findAll()
        ];
        return view('pejabat/lemburform', $data);
    }

    public function approval($id) //FOTO REQUIRED
    {

        $ketidakhadiranModel = new AbsenceModel();

        $ketidakhadiranModel->update($id, [
            'status_pengajuan' => "Approved",
        ]);

        session()->setFlashdata('success', 'Ajuan absensi telah di approve');

        return redirect()->to(base_url('pejabat/lemburform'));
    }
}
