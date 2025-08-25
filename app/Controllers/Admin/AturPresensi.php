<?php

namespace App\Controllers\Admin;

use App\Models\HolidayModel;

use App\Controllers\BaseController;


class AturPresensi extends BaseController
{
    public function index()
    {
        $model = new HolidayModel();
        $data = [
            'title' => 'Atur Tanggal Presensi',
            'holiday' => $model->findAll()
        ];

        return view('admin/atur_presensi/detail', $data);
    }

    public function create()
    {
        helper(['form']);

        $data = [
            'title' => 'Tambah Atur Presensi',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/atur_presensi/create', $data);
    }

    public function store()
    {
        helper(['form']);

        $rules = [ //Check if the date and name is same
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
            echo view('admin/atur_presensi/create', $data);
        } else {

            $model = new HolidayModel();
            $model->save([
                'date' => $this->request->getPost('date'),
                'name' => $this->request->getPost('name'),
                'is_national' => $this->request->getPost('is_national') ? 1 : 0
            ]);

            session()->setFlashdata('sukses', 'Data Libur berhasil ditambahkan');

            return redirect()->to('admin/atur_presensi');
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
            // 'date' => $model->findAll(),
            // 'name' => $model->findAll(),
            'validation' => \Config\Services::validation()
        ];

        // $data['atur_presensi'] = $model->find($id);

        return view('admin/atur_presensi/edit', $data);
    }

    public function update($id)
    {
        $rules = [ //Check if the date and name is same
            'date' => [
                // 'rules' => 'required|valid_date|is_unique[holidays.date,id,{$id}]' default edit function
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
            echo view('admin/atur_presensi/edit', $data);
        } else {

            $model = new HolidayModel();
            $model->update($id, [
                'date' => $this->request->getPost('date'),
                'name' => $this->request->getPost('name'),
                'is_national' => $this->request->getPost('is_national') ? 1 : 0
            ]);

            session()->setFlashdata('sukses', 'Data Libur berhasil ditambahkan');

            return redirect()->to('admin/atur_presensi');
        }
    }

    public function delete($id)
    {
        $model = new HolidayModel();

        $model->delete($id);

        session()->setFlashdata('sukses', 'Data Libur berhasil dihapus');

        return redirect()->to('admin/atur_presensi');
    }
}
