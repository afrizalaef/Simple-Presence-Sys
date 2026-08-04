<?php

namespace App\Controllers\Pejabat;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EmployeeModel;
use App\Models\UserModel;
use App\Models\AttendanceInfoModel;
use App\Models\PositionModel;
use App\Models\RoleModel;

class DataPegawai extends BaseController
{
    //Menampilkan Detail Data Pegawai

    public function detail($id = null)
    {
        $pegawaiModel = new EmployeeModel();

        if ($id == null) {
            $id = session()->get('id_pegawai');
        }

        if (!$id) {
            return redirect()->to('/login')->with('error', 'Silahkan Login Terlebih Dahulu');
        }

        $pegawai = $pegawaiModel
            ->select('pegawai.*, users.status, info_presensi.nama_lokasi AS lokasi_presensi, role.role AS nama_role, jabatan.jabatan')
            ->join('users', 'users.id_pegawai = pegawai.id', 'left')
            ->join('info_presensi', 'info_presensi.id = pegawai.info_presensi', 'left')
            ->join('role', 'role.id = users.role', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan', 'left')
            ->where('pegawai.id', $id)
            ->first();

        $data = [
            'title' => 'Detail Pejabat',
            'pegawai' => $pegawai,
        ];

        // dd($data);

        return view('pejabat/detail_user', $data);
    }
}
