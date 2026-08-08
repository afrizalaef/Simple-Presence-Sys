<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\AbsenceModel;

class Absence extends BaseController
{
    public function index()
    {
        $absenceModel = new AbsenceModel();

        $data = [
            'title' => 'Absence',
            'ketidakhadiran' => $absenceModel->findAll()
        ];
        return view('admin/absence', $data);
    }

    public function approval($id)
    {
        $absenceModel = new AbsenceModel();

        $absenceModel->update($id, [
            'status_pengajuan' => "Approved",
        ]);

        session()->setFlashdata('success', 'Absence request has been approved');

        return redirect()->to(base_url('admin/absence'));
    }
}
