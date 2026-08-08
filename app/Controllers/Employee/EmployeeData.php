<?php

namespace App\Controllers\Employee;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EmployeeModel;
use App\Models\UserModel;
use App\Models\AttendanceInfoModel;
use App\Models\PositionModel;
use App\Models\RoleModel;

class EmployeeData extends BaseController
{
    public function detail($id = null)
    {
        $employeeModel = new EmployeeModel();

        if ($id == null) {
            $id = session()->get('id_pegawai');
        }

        if (!$id) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }

        $employee = $employeeModel
            ->select('pegawai.*, users.status, info_presensi.nama_lokasi AS lokasi_presensi, role.role AS nama_role, jabatan.jabatan')
            ->join('users', 'users.id_pegawai = pegawai.id', 'left')
            ->join('info_presensi', 'info_presensi.id = pegawai.info_presensi', 'left')
            ->join('role', 'role.id = users.role', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan', 'left')
            ->where('pegawai.id', $id)
            ->first();

        $data = [
            'title' => 'Employee Detail',
            'pegawai' => $employee,
        ];

        return view('employee/detail_user', $data);
    }
}
