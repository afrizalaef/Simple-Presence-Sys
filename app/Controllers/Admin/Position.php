<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PositionModel;

class Position extends BaseController
{
    public function index()
    {
        $positionModel = new PositionModel();

        $data = [
            'title' => 'Data Jabatan',
            'jabatan' => $positionModel->findAll()
        ];
        return view('admin/positions/jabatan', $data);
    }

    //Add Position
    public function create()
    {
        $data = [
            'title' => 'Tambah Jabatan',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/positions/create', $data);
    }

    public function store()
    {
        $rules = [
            'jabatan' => [
                'rules' => 'required|is_unique[jabatan.jabatan]',
                'errors' => [
                    'required' => "Nama Jabatan Wajib Diisi",
                    'is_unique' => "Nama Jabatan sudah ada"
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            $data = [
                'title' => 'Tambah Jabatan',
                'validation' => \Config\Services::validation()
            ];
            echo view('admin/positions/create', $data);
        } else {
            $positionModel = new PositionModel();
            $positionModel->insert([
                'jabatan' => $this->request->getPost('jabatan')
            ]);

            session()->setFlashdata('success', 'Data Jabatan berhasil ditambahkan');

            return redirect()->to(base_url('admin/positions'));
        }
    }

    public function edit($id)
    {
        $positionModel = new PositionModel();
        $data = [
            'title' => 'Ubah Jabatan',
            'jabatan' => $positionModel->find($id),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/positions/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'jabatan' => [
                'rules' => 'required|is_unique[jabatan.jabatan]',
                'errors' => [
                    'required' => "Nama Jabatan Wajib Diisi",
                    'is_unique' => "Nama Jabatan sudah ada"
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            $positionModel = new PositionModel();
            $data = [
                'title' => 'Ubah Jabatan',
                'jabatan' => $positionModel->find($id),
                'validation' => \Config\Services::validation()
            ];
            echo view('admin/positions/edit', $data);
        } else {
            $positionModel = new PositionModel();
            $positionModel->update($id, [
                'jabatan' => $this->request->getPost('jabatan')
            ]);

            session()->setFlashdata('success', 'Data Jabatan berhasil diubah');

            return redirect()->to(base_url('admin/positions'));
        }
    }

    public function delete($id)
    {
        $positionModel = new PositionModel();

        $jabatan = $positionModel->find($id);
        if ($jabatan) {
            $positionModel->delete($id);
            session()->setFlashdata('success', 'Data Jabatan berhasil dihapus');

            return redirect()->to(base_url('admin/positions'));
        }
    }
}
