<?php

namespace App\Controllers\Admin;

use App\Models\HolidayModel;

use App\Controllers\BaseController;


class AttendanceSetup extends BaseController
{
    public function index()
    {
        $model = new HolidayModel();
        $data = [
            'title' => 'Atur Tanggal Presensi',
            'holiday' => $model->findAll()
        ];

        return view('admin/attendance_setup/detail', $data);
    }

    //Add Holiday Date
    public function create()
    {
        helper(['form']);

        $data = [
            'title' => 'Tambah Atur Presensi',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/attendance_setup/create', $data);
    }

    public function store()
    {
        helper(['form']);

        $rules = [
            'date' => [
                'rules' => 'required|valid_date|is_unique[holidays.date]',
                'errors' => [
                    'required' => "Tanggal libur harus diisi",
                    'is_unique' => "Tanggal sudah dianggap libur"
                ],
            ],
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Keterangan libur harus diisi"
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            $data = [
                'title' => 'Tambah Data Libur',
                'validation' => \Config\Services::validation()
            ];
            echo view('admin/attendance_setup/create', $data);
        } else {

            $model = new HolidayModel();
            $model->save([
                'date' => $this->request->getPost('date'),
                'name' => $this->request->getPost('name'),
                'is_national' => $this->request->getPost('is_national') ? 1 : 0
            ]);

            session()->setFlashdata('success', 'Data Libur berhasil ditambahkan');

            return redirect()->to('admin/attendance_setup');
        }
    }

    public function edit($id)
    {
        helper(['form']);

        $model = new HolidayModel();
        $holiday = $model->find($id);

        $data = [
            'title' => 'Ubah data Libur',
            'holiday' => $holiday,
            'validation' => \Config\Services::validation()
        ];

        return view('admin/attendance_setup/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'date' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => "Tanggal libur harus diisi",
                    'is_unique' => "Tanggal sudah dianggap libur"
                ],
            ],
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Keterangan libur harus diisi"
                ],
            ],
        ];

        if (!$this->validate($rules)) {

            $model = new HolidayModel();
            $data = [
                'title' => 'Ubah Libur',
                'holiday' => $model->find($id),
                'validation' => \Config\Services::validation()
            ];
            echo view('admin/attendance_setup/edit', $data);
        } else {

            $model = new HolidayModel();
            $model->update($id, [
                'date' => $this->request->getPost('date'),
                'name' => $this->request->getPost('name'),
                'is_national' => $this->request->getPost('is_national') ? 1 : 0
            ]);

            session()->setFlashdata('success', 'Data Libur berhasil ditambahkan');

            return redirect()->to('admin/attendance_setup');
        }
    }

    public function delete($id)
    {
        $model = new HolidayModel();

        $model->delete($id);

        session()->setFlashdata('success', 'Data Libur berhasil dihapus');

        return redirect()->to('admin/attendance_setup');
    }
}
