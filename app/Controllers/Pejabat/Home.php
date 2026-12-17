<?php

namespace App\Controllers\Pejabat;

use App\Controllers\BaseController;
use App\Models\EmployeeModel;
use App\Models\AttendanceModel;
use App\Models\AttendanceInfoModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\App;
// use App\Models\AbsenceModel;

class Home extends BaseController
{
    public function index() //Tampilan Home Pegawai
    {
        $attendance_info = new AttendanceInfoModel();
        $employee_model = new EmployeeModel();
        $attendance_model = new AttendanceModel();

        $id_pegawai = session()->get('id_pegawai');
        $pegawai = $employee_model->where('id', $id_pegawai)->first();

        // dd($id_pegawai);
        // $substitute = $info_presensi->where('id', $pegawai['info_presensi'])->first();

        $data = [
            'title' => 'Homepage',
            'pegawai' => $pegawai,
            'info_presensi' => $attendance_info->where('id', $pegawai['info_presensi'])->first(), //error here man where tf
            'attendance_check' => $attendance_model->where('id_pegawai', $id_pegawai)->where('tanggal_masuk', date('Y-m-d'))->countAllResults(),
            'checkout_check' => $attendance_model->where('id_pegawai', $id_pegawai)->where('tanggal_masuk', date('Y-m-d'))->where('tanggal_keluar >', '2000-01-01')->countAllResults(),
            'current_checkin' => $attendance_model->where('id_pegawai', $id_pegawai)->where('tanggal_masuk', date('Y-m-d'))->first()
        ];

        return view('pejabat/home', $data); //ambil data diatas

    }

    public function checkIn() //method mengambil input presensi (Absen Masuk+Keluar)
    {
        $latitude_pegawai = (float) $this->request->getPost('latitude_pegawai');
        $latitude_kantor = (float) $this->request->getPost('latitude_kantor');
        $radius = $this->request->getPost('radius');

        $jarak = sin(deg2rad($latitude_pegawai)) * sin(deg2rad($latitude_kantor)) + cos(deg2rad($latitude_pegawai)) * cos(deg2rad($latitude_kantor));
        $jarak = acos($jarak);
        $jarak = rad2deg($jarak);
        $mil = $jarak * 60 * 1.1515;
        $km = $mil * 1.609344;
        $jarak_meter = floor($km * 1000);

        // Radius Turned : Off
        // if ($jarak_meter > $radius) {
        //     session()->setFlashdata('gagal', 'Diluar radius kantor');
        //     return redirect()->to(base_url('pejabat/home'));
        // } else {

        $data = [
            'title' => 'Isi form',
            'id_pegawai' => $this->request->getPost('id_pegawai'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
            'tanggal_keluar' => $this->request->getPost('tanggal_keluar'),
            'jam_masuk' => $this->request->getPost('jam_masuk'),
            'jam_keluar' => $this->request->getPost('jam_keluar')
        ];
        return view('pejabat/ambil_info', $data);
        // }
    }

    public function checkInAction() //Halaman Input Presensi / Webcam (Masuk+Keluar)
    {
        $request = \Config\Services::request();
        $id_pegawai = $request->getPost('id_pegawai'); // <<
        $tanggal_masuk = $request->getPost('tanggal_masuk');
        $tanggal_keluar = $request->getPost('tanggal_masuk');
        $jam_masuk = $request->getPost('jam_masuk');
        $jam_keluar = $request->getPost('jam_masuk');
        $foto_masuk = $request->getPost('foto_masuk');
        $foto_keluar = $request->getPost('foto_masuk');

        // --- NEW Check if this employee is allowed on weekend, ---
        // Get Pegawai Data
        $pegawaiModel = new \App\Models\EmployeeModel();
        $pegawai = $pegawaiModel->find($id_pegawai);

        //Cek Eksistensi Data Pegawai
        if (!$pegawai) {
            session()->setFlashdata('gagal', 'User tidak ditemukan');
            return redirect()->to(base_url('pejabat/home'));
        }

        //Jabatan security check
        $jabatan = strtolower($pegawai['jabatan']);
        $isSecurity = ($jabatan == 'security');

        // NEW weekend check, 0=Sunday, 6=Saturday
        $dayOfWeek = date('w', strtotime($tanggal_masuk));
        $isWeekend = ($dayOfWeek == 0 || $dayOfWeek == 6);

        // $userModel = new \App\Models\UserModel();
        // $pegawai = $userModel->find($id_pegawai);

        //Cek apakah sekarang weekend?
        if ($isWeekend && !$pegawai['weekend_allowed']) { //Error here (No Feedback)
            session()->setFlashdata('gagal', 'Presensi ditolak: Hari Libur Akhir Pekan');
            return redirect()->to(base_url('pejabat/home'));
        }

        //cek apakah hari ini hari libur dan security logged in
        $holidayModel = new \App\Models\HolidayModel();
        $holiday = $holidayModel->where('date', $tanggal_masuk)->first();

        if ($holiday) {
            if ($holiday['is_national']) {
                session()->setFlashdata('gagal', 'Presensi ditolak: Hari Libur Nasional');
                return redirect()->to(base_url('pejabat/home'));
            } elseif (!$isSecurity) {
                session()->setFlashdata('gagal', 'Presensi ditolak: Hari Libur Staf');
                return redirect()->to(base_url('pejabat/home'));
            }
        }

        // $isHoliday = $holidayModel //old function
        //     ->where('date', $tanggal_masuk)
        //     ->countAllResults() > 0;

        // if ($isHoliday) {
        //     session()->setFlashdata('gagal', 'Presensi ditolak: Diluar Jadwal Kehadiran');
        //     return redirect()->to(base_url('pegawai/home'));
        // }

        //NEW Handle Foto Saving
        $foto_masuk = str_replace('data:image/jpeg;base64', '', $foto_masuk);
        $foto_masuk = base64_decode($foto_masuk);

        //Format file upload foto
        $foto_dir = 'uploads/' . $id_pegawai . '_' . time() . '.jpg';
        $nama_foto = $id_pegawai . '_' . time() . '.jpg';
        file_put_contents($foto_dir, $foto_masuk);

        $attendance_model = new AttendanceModel();
        $attendance_model->insert([
            'id_pegawai' => $id_pegawai,
            'tanggal_masuk' => $tanggal_masuk,
            'tanggal_keluar' => $tanggal_keluar,
            'jam_masuk' => $jam_masuk,
            'jam_keluar' => $jam_keluar,
            'foto_masuk' => $nama_foto,
            'foto_keluar' => $nama_foto
        ]);

        session()->setFlashdata('success', 'Presensi berhasil!');
        return redirect()->to(base_url('pejabat/home'));
    }

}
