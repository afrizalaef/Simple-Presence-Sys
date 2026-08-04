<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\AttendanceInfoModel;

class AttendanceLocation extends BaseController
{

    function __construct() //filler when empty -> set_value
    {
        helper(['url', 'form']);
    }

    public function index()
    {
        $attendanceInfoModel = new AttendanceInfoModel();

        $data = [
            'title' => 'Data Info Presensi',
            'info_presensi' => $attendanceInfoModel->findAll()
        ];
        return view('admin/attendance_locations/info_presensi', $data);
    }

    public function detail($id)
    {
        $attendanceInfoModel = new AttendanceInfoModel();
        $data = [
            'title' => 'Detail Info Presensi',
            'info_presensi' => $attendanceInfoModel->find($id),
        ];
        return view('admin/attendance_locations/detail', $data);
    }

    //Add Attendance Location
    public function create()
    {
        $data = [
            'title' => 'Tambah Info Presensi',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/attendance_locations/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_lokasi' => [
                'rules' => 'required|is_unique[jabatan.jabatan]',
                'errors' => [
                    'required' => "Nama Lokasi Wajib Diisi",
                    'is_unique' => "Nama Lokasi sudah ada"
                ],
            ],
            'alamat_lokasi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Alamat Lokasi Wajib Diisi"
                ],
            ],
            'tipe_lokasi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Tipe Lokasi Wajib Diisi"
                ],
            ],
            'latitude' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Latitude Wajib Diisi"
                ],
            ],
            'longitude' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Longitude Wajib Diisi"
                ],
            ],
            'radius' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Radius Wajib Diisi"
                ],
            ],
            'zona_waktu' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Zona Waktu Wajib Dipilih"
                ],
            ],
            'jam_masuk' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Jam Masuk Wajib Diisi"
                ],
            ],
            'jam_pulang' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Jam Pulang Wajib Diisi"
                ],
            ],

        ];

        if (!$this->validate($rules)) {
            $data = [
                'title' => 'Tambah Info Presensi',
                'validation' => \Config\Services::validation()
            ];
            echo view('admin/attendance_locations/create', $data);
        } else {
            $attendanceInfoModel = new AttendanceInfoModel();
            $attendanceInfoModel->insert([
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'tipe_lokasi' => $this->request->getPost('tipe_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'radius' => $this->request->getPost('radius'),
                'zona_waktu' => $this->request->getPost('zona_waktu'),
                'jam_masuk' => $this->request->getPost('jam_masuk'),
                'jam_pulang' => $this->request->getPost('jam_pulang'),
            ]);

            session()->setFlashdata('success', 'Data Info Presensi berhasil ditambahkan');

            return redirect()->to(base_url('admin/attendance_locations'));
        }
    }

    public function edit($id)
    {
        $attendanceInfoModel = new AttendanceInfoModel();
        $data = [
            'title' => 'Ubah Info Presensi',
            'info_presensi' => $attendanceInfoModel->find($id),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/attendance_locations/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_lokasi' => [
                'rules' => 'required|is_unique[jabatan.jabatan]',
                'errors' => [
                    'required' => "Nama Lokasi Wajib Diisi",
                    'is_unique' => "Nama Lokasi sudah ada"
                ],
            ],
            'alamat_lokasi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Alamat Lokasi Wajib Diisi"
                ],
            ],
            'tipe_lokasi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Tipe Lokasi Wajib Diisi"
                ],
            ],
            'latitude' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Latitude Wajib Diisi"
                ],
            ],
            'longitude' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Longitude Wajib Diisi"
                ],
            ],
            'radius' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Radius Wajib Diisi"
                ],
            ],
            'zona_waktu' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Zona Waktu Wajib Dipilih"
                ],
            ],
            'jam_masuk' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Jam Masuk Wajib Diisi"
                ],
            ],
            'jam_pulang' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Jam Pulang Wajib Diisi"
                ],
            ],

        ];

        if (!$this->validate($rules)) {
            $attendanceInfoModel = new AttendanceInfoModel();
            $data = [
                'title' => 'Ubah Info Presensi',
                'info_presensi' => $attendanceInfoModel->find($id),
                'validation' => \Config\Services::validation()
            ];
            echo view('admin/attendance_locations/edit', $data);
        } else {
            $attendanceInfoModel = new AttendanceInfoModel();
            $attendanceInfoModel->update($id, [
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'tipe_lokasi' => $this->request->getPost('tipe_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'radius' => $this->request->getPost('radius'),
                'zona_waktu' => $this->request->getPost('zona_waktu'),
                'jam_masuk' => $this->request->getPost('jam_masuk'),
                'jam_pulang' => $this->request->getPost('jam_pulang'),
            ]);

            session()->setFlashdata('success', 'Data Info Presensi berhasil diubah');

            return redirect()->to(base_url('admin/attendance_locations'));
        }
    }

    public function delete($id)
    {
        $attendanceInfoModel = new AttendanceInfoModel();

        $info_presensi = $attendanceInfoModel->find($id);
        if ($info_presensi) {
            $attendanceInfoModel->delete($id);
            session()->setFlashdata('success', 'Data Info Presensi berhasil dihapus');

            return redirect()->to(base_url('admin/attendance_locations'));
        }
    }
}
