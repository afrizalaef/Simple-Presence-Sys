<?php

namespace App\Controllers\Employee;

use App\Controllers\BaseController;
use App\Models\AttendanceInfoModel;
use App\Models\EmployeeModel;
use App\Models\AttendanceModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\App;

class Home extends BaseController
{
    public function index()
    {
        $attendance_info = new AttendanceInfoModel();
        $employee_model = new EmployeeModel();
        $attendance_model = new AttendanceModel();

        $id_pegawai = session()->get('id_pegawai');
        $employee = $employee_model->where('id', $id_pegawai)->first();

        $data = [
            'title' => 'Homepage',
            'pegawai' => $employee,
            'info_presensi' => $attendance_info->where('id', $employee['info_presensi'])->first(),
            'attendance_check' => $attendance_model->where('id_pegawai', $id_pegawai)->where('tanggal_masuk', date('Y-m-d'))->countAllResults(),
            'checkout_check' => $attendance_model->where('id_pegawai', $id_pegawai)->where('tanggal_masuk', date('Y-m-d'))->where('tanggal_keluar >', '2000-01-01')->countAllResults(),
            'current_checkin' => $attendance_model->where('id_pegawai', $id_pegawai)->where('tanggal_masuk', date('Y-m-d'))->first()
        ];

        return view('employee/home', $data);
    }

    public function checkIn()
    {
        $employee_lat = (float) $this->request->getPost('latitude_pegawai');
        $office_lat = (float) $this->request->getPost('latitude_kantor');
        $radius = $this->request->getPost('radius');

        $distance = sin(deg2rad($employee_lat)) * sin(deg2rad($office_lat)) + cos(deg2rad($employee_lat)) * cos(deg2rad($office_lat));
        $distance = acos($distance);
        $distance = rad2deg($distance);
        $miles = $distance * 60 * 1.1515;
        $km = $miles * 1.609344;
        $distance_meters = floor($km * 1000);

        $data = [
            'title' => 'Fill Form',
            'id_pegawai' => $this->request->getPost('id_pegawai'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
            'jam_masuk' => $this->request->getPost('jam_masuk'),
        ];
        return view('employee/ambil_info', $data);
    }

    public function checkInAction()
    {
        $request = \Config\Services::request();
        $id_pegawai = $request->getPost('id_pegawai');
        $tanggal_masuk = $request->getPost('tanggal_masuk');
        $jam_masuk = $request->getPost('jam_masuk');
        $foto_masuk = $request->getPost('foto_masuk');

        // Get Employee Data
        $employeeModel = new \App\Models\EmployeeModel();
        $employee = $employeeModel->find($id_pegawai);

        // Check employee existence
        if (!$employee) {
            session()->setFlashdata('gagal', 'Employee not found');
            return redirect()->to(base_url('employee/home'));
        }

        // Position security check
        $positionModel = new \App\Models\PositionModel();
        $position = strtolower($positionModel->find($employee['jabatan'])['jabatan'] ?? '');
        $isSecurity = ($position == 'security');

        // Weekend check, 0=Sunday, 6=Saturday
        $dayOfWeek = date('w', strtotime($tanggal_masuk));
        $isWeekend = ($dayOfWeek == 0 || $dayOfWeek == 6);

        // Check if today is weekend
        if ($isWeekend && !$employee['weekend_allowed']) {
            session()->setFlashdata('gagal', 'Attendance rejected: Weekend Holiday');
            return redirect()->to(base_url('employee/home'));
        }

        // Check if today is a holiday
        $holidayModel = new \App\Models\HolidayModel();
        $holiday = $holidayModel->where('date', $tanggal_masuk)->first();

        if ($holiday) {
            if ($holiday['is_national']) {
                session()->setFlashdata('gagal', 'Attendance rejected: National Holiday');
                return redirect()->to(base_url('employee/home'));
            } elseif (!$isSecurity) {
                session()->setFlashdata('gagal', 'Attendance rejected: Staff Holiday');
                return redirect()->to(base_url('employee/home'));
            }
        }

        // Handle Photo Saving
        $foto_masuk = str_replace('data:image/jpeg;base64', '', $foto_masuk);
        $foto_masuk = base64_decode($foto_masuk);

        // Photo upload format
        $photo_dir = 'uploads/' . $id_pegawai . '_' . time() . '.jpg';
        $photo_name = $id_pegawai . '_' . time() . '.jpg';
        file_put_contents($photo_dir, $foto_masuk);

        $attendance_model = new AttendanceModel();
        $attendance_model->insert([
            'id_pegawai' => $id_pegawai,
            'tanggal_masuk' => $tanggal_masuk,
            'jam_masuk' => $jam_masuk,
            'foto_masuk' => $photo_name
        ]);

        session()->setFlashdata('success', 'Check-in successful!');
        return redirect()->to(base_url('employee/home'));
    }

    public function checkOut($id)
    {
        $employee_lat = (float) $this->request->getPost('latitude_pegawai');
        $office_lat = (float) $this->request->getPost('latitude_kantor');
        $radius = $this->request->getPost('radius');

        $distance = sin(deg2rad($employee_lat)) * sin(deg2rad($office_lat)) + cos(deg2rad($employee_lat)) * cos(deg2rad($office_lat));
        $distance = acos($distance);
        $distance = rad2deg($distance);
        $miles = $distance * 60 * 1.1515;
        $km = $miles * 1.609344;
        $distance_meters = floor($km * 1000);

        $data = [
            'title' => 'Fill Form',
            'id_presensi' => $id,
            'tanggal_keluar' => $this->request->getPost('tanggal_keluar'),
            'jam_keluar' => $this->request->getPost('jam_keluar'),
        ];
        return view('employee/ambil_info_keluar', $data);
    }

    public function checkOutAction($id)
    {
        $request = \Config\Services::request();
        $tanggal_keluar = $request->getPost('tanggal_keluar');
        $jam_keluar = $request->getPost('jam_keluar');
        $foto_keluar = $request->getPost('foto_keluar');

        $foto_keluar = str_replace('data:image/jpeg;base64', '', $foto_keluar);
        $foto_keluar = base64_decode($foto_keluar);

        // Photo upload format
        $photo_dir = 'uploads/' . $id . '_' . time() . '.jpg';
        $photo_name = $id . '_' . time() . '.jpg';
        file_put_contents($photo_dir, $foto_keluar);

        $attendance_model = new AttendanceModel();
        $attendance_model->update($id, [
            'tanggal_keluar' => $tanggal_keluar,
            'jam_keluar' => $jam_keluar,
            'foto_keluar' => $photo_name
        ]);

        session()->setFlashdata('success', 'Check-out successful!');

        return redirect()->to(base_url('employee/home'));
    }
}
