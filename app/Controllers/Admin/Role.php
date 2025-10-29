<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\RoleModel;

class Role extends BaseController
{
    public function index()
    {
        $roleModel = new RoleModel();

        $data = [
            'title' => 'Data Role',
            'role' => $roleModel->findAll()
        ];
        return view('admin/role/role', $data);
    }

    // Tambah Data Role
    public function create()
    {
        $data = [
            'title' => 'Tambah Role',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/role/create', $data);
    }

    public function store() //is_unique optional?
    {
        $rules = [
            'role' => [
                'rules' => 'required|is_unique[role.role]',
                'errors' => [
                    'required' => "Nama Role Wajib Diisi",
                    'is_unique' => "Nama Role sudah ada"
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            $data = [
                'title' => 'Tambah Role',
                'validation' => \Config\Services::validation()
            ];
            echo view('admin/role/create', $data);
        } else {
            $roleModel = new RoleModel();
            $roleModel->insert([
                'role' => $this->request->getPost('role')
            ]);

            session()->setFlashdata('sukses', 'Data role berhasil ditambahkan');

            return redirect()->to(base_url('admin/role'));
        }
    }

    public function edit($id)
    {
        $roleModel = new RoleModel();
        $data = [
            'title' => 'Ubah role',
            'role' => $roleModel->find($id),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/role/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'role' => [
                'rules' => 'required|is_unique[role.role]',
                'errors' => [
                    'required' => "Nama role Wajib Diisi",
                    'is_unique' => "Nama role sudah ada"
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            $roleModel = new RoleModel();
            $data = [
                'title' => 'Ubah role',
                'role' => $roleModel->find($id),
                'validation' => \Config\Services::validation()
            ];
            echo view('admin/role/edit', $data);
        } else {
            $roleModel = new RoleModel();
            $roleModel->update($id, [
                'role' => $this->request->getPost('role')
            ]);

            session()->setFlashdata('sukses', 'Data role berhasil diubah');

            return redirect()->to(base_url('admin/role'));
        }
    }

    public function delete($id)
    {
        $roleModel = new RoleModel();

        $role = $roleModel->find($id);
        if ($role) {
            $roleModel->delete($id);
            session()->setFlashdata('sukses', 'Data role berhasil dihapus');

            return redirect()->to(base_url('admin/role'));
        }
    }
}
