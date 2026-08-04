<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\AbsenceModel;

class Ketidakhadiran extends BaseController
{
    public function index()
    {
        $absenceModel = new AbsenceModel();

        $data = [
            'title' => 'Ketidakhadiran',
            'ketidakhadiran' => $absenceModel->findAll()
        ];
        return view('admin/ketidakhadiran', $data);
    }

    public function approval($id)
    {
        $absenceModel = new AbsenceModel();

        $absenceModel->update($id, [
            'status_pengajuan' => "Approved",
        ]);

        session()->setFlashdata('success', 'Ajuan absensi telah di approve');

        return redirect()->to(base_url('admin/ketidakhadiran'));
    }
}
