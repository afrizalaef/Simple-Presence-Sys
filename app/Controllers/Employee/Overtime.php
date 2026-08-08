<?php

namespace App\Controllers\Employee;

use App\Controllers\BaseController;
use App\Models\AbsenceModel;
use CodeIgniter\HTTP\ResponseInterface;

// OVERTIME MODULE - CURRENTLY DISABLED / UNUSED CONTROLLER
class Overtime extends BaseController
{
    function __construct()
    {
        helper(['url', 'form']);
    }

    public function index()
    {
        $absenceModel = new AbsenceModel();
        $id_pegawai = session()->get('id_pegawai');
        $data = [
            'title' => 'Overtime Request',
            'lembur' => $absenceModel->where('id_pegawai', $id_pegawai)->findAll()
        ];
        return view('employee/lemburan', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Submit Overtime Request',
            'validation' => \Config\Services::validation()
        ];
        return view('employee/create_lembur', $data);
    }

    public function store()
    {
        $rules = [
            'keterangan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Reason is required"
                ],
            ],
            'tanggal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Date must be selected"
                ],
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Description is required"
                ],
            ],

            'file' => [
                'rules' => 'uploaded[file]|max_size[file,10240]|mime_in[file,image/png,image/jpeg,image/jpg,application/pdf]',
                'errors' => [
                    'uploaded' => "Evidence file must be uploaded",
                    'max_size' => "File size exceeds 10MB",
                    'mime_in' => "Please upload in PNG, JPEG or PDF format",
                ],
            ]

        ];

        if (!$this->validate($rules)) {
            $data = [
                'title' => 'Submit Overtime Request',
                'validation' => \Config\Services::validation()
            ];
            return view('employee/create_lembur', $data);
        } else {
            $absenceModel = new AbsenceModel();

            $file = $this->request->getFile('file');
            if ($file->getError() == 4) {
                $file_name = '';
            } else {
                $file_name = $file->getRandomName();
                $file->move('file_lembur', $file_name);
            }

            $absenceModel = new AbsenceModel();
            $absenceModel->insert([
                'id_pegawai' => $this->request->getPost('id_pegawai'),
                'keterangan' => $this->request->getPost('keterangan'),
                'tanggal' => $this->request->getPost('tanggal'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'status_pengajuan' => 'Pending',
                'file' => $file_name,
            ]);

            session()->setFlashdata('success', 'Request successfully submitted');

            return redirect()->to(base_url('employee/overtime'));
        }
    }

    public function edit($id)
    {
        $absenceModel = new AbsenceModel();

        $data = [
            'title' => 'Edit Overtime Request',
            'ketidakhadiran' => $absenceModel->find($id),
            'validation' => \Config\Services::validation()
        ];
        return view('employee/edit_lembur', $data);
    }

    public function update($id)
    {
        $rules = [
            'keterangan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Reason is required"
                ],
            ],
            'tanggal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Date must be selected"
                ],
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Description is required"
                ],
            ],
        ];

        if (!$this->validate($rules)) {

            $absenceModel = new AbsenceModel();
            $data = [
                'title' => 'Edit Leave Request',
                'ketidakhadiran' => $absenceModel->find($id),
                'validation' => \Config\Services::validation()
            ];
            return view('employee/edit_lembur', $data);
        } else {

            $absenceModel = new AbsenceModel();

            $file = $this->request->getFile('file');
            if ($file->getError() == 4) {
                $file_name = $this->request->getPost('file_nama');
            } else {
                $file_name = $file->getRandomName();
                $file->move('file_lembur', $file_name);
            }

            $absenceModel->update($id, [
                'keterangan' => $this->request->getPost('keterangan'),
                'tanggal' => $this->request->getPost('tanggal'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'status_pengajuan' => 'Pending',
                'file' => $file_name,
            ]);

            session()->setFlashdata('success', 'Overtime request successfully updated');

            return redirect()->to(base_url('employee/overtime'));
        }
    }

    public function delete($id)
    {
        $absenceModel = new AbsenceModel();

        $absence = $absenceModel->find($id);
        if ($absence) {
            $absenceModel->where('id_pegawai', $id)->delete();
            $absenceModel->delete($id);
        }
        session()->setFlashdata('success', 'Request data successfully deleted');
        return redirect()->to(base_url('employee/overtime'));
    }
}
