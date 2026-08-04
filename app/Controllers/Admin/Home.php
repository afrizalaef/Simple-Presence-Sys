<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AbsenceModel;
use App\Models\EmployeeModel;
use App\Models\AttendanceModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index()
    {
        date_default_timezone_set('Asia/Jakarta'); ## Graph Table Stuff ##
        $employee_model = new EmployeeModel();
        $attendance_model = new AttendanceModel();
        $absence_model = new AbsenceModel();

        // ✅ Get current admin info from session
        $id_pegawai = session()->get('id_pegawai');
        $employee = $employee_model->where('id', $id_pegawai)->first();

        // ✅ Safeguard: Employee not found
        if (!$employee) {
            session()->setFlashdata('error', 'Data pegawai tidak ditemukan.');
            return redirect()->to(base_url('login'));
        }

        $data = [
            'title' => 'Homepage',
            'pegawai' => $employee,
            'total_employees' => $employee_model->countAllResults(),
            'total_attendance' => $attendance_model->where('tanggal_masuk', date('Y-m-d'))->countAllResults(),
            'total_absence' => $absence_model->where('tanggal', date('Y-m-d'))->countAllResults(),
        ];
        return view('admin/home', $data);
    }
}
