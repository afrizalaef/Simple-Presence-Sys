<?php

namespace App\Controllers\Pegawai;

use App\Controllers\BaseController;
use App\Models\KetidakhadiranModel; //change to lembur model?
use CodeIgniter\HTTP\ResponseInterface;

// METHOD LEMBUR DISABLED - MAYHAPS UNUSED CONTROLLER
class Lembur extends BaseController // --- STILL BASE FROM KETIDAKHADIRAN--- (return already fixed, -minus table)
{
    function __construct() //filler when empty -> set_value
    {
        helper(['url', 'form']);
    }

    public function index()
    {
        $ketidakhadiranModel = new KetidakhadiranModel();
        $id_pegawai = session()->get('id_pegawai');
        $data = [
            'title' => 'Ajuan Kerja Lembur',
            'lembur' => $ketidakhadiranModel->where('id_pegawai', $id_pegawai)->findAll()
        ];
        return view('pegawai/lembur', $data);
    }

    public function create()
    {
        // $ketidakhadiranModel = new KetidakhadiranModel();
        $data = [
            'title' => 'Ajukan Lembur',
            'validation' => \Config\Services::validation()
        ];
        return view('pegawai/create_lembur', $data);
    }

    public function store() //is_unique optional?
    {
        $rules = [
            'keterangan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Keterangan Wajib Diisi"
                ],
            ],
            'tanggal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Tanggal Wajib Dipilih"
                ],
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Deskripsi Wajib Diisi"
                ],
            ],

            'file' => [
                'rules' => 'uploaded[file]|max_size[file,10240]|mime_in[file,image/png,image/jpeg,image/jpg,application/pdf]',
                'errors' => [
                    'uploaded' => "File bukti Wajib Diupload",
                    'max_size' => "Ukuran foto melebihi 10MB",
                    'mime_in' => "Mohon upload dalam format PNG, JPEG atau PDF",
                ],
            ]

        ];

        if (!$this->validate($rules)) {
            $data = [
                'title' => 'Ajukan Kerja Lembur',
                'validation' => \Config\Services::validation()
            ];
            return view('pegawai/create_lembur', $data);
        } else {
            $ketidakhadiranModel = new KetidakhadiranModel();

            $file = $this->request->getFile('file');
            if ($file->getError() == 4) {
                $nama_file = '';
            } else {
                $nama_file = $file->getRandomName();
                $file->move('file_lembur', $nama_file);
            }
            //saving dir

            $ketidakhadiranModel = new KetidakhadiranModel();
            $ketidakhadiranModel->insert([
                'id_pegawai' => $this->request->getPost('id_pegawai'),
                'keterangan' => $this->request->getPost('keterangan'),
                'tanggal' => $this->request->getPost('tanggal'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'status_pengajuan' => 'Pending',
                'file' => $nama_file,
            ]);

            session()->setFlashdata('sukses', 'Ajuan berhasil ditambahkan');

            return redirect()->to(base_url('pegawai/lembur'));
        }
    }

    public function edit($id)
    {
        $ketidakhadiranModel = new KetidakhadiranModel();

        $data = [
            'title' => 'Ubah Ajuan Lembur',
            'ketidakhadiran' => $ketidakhadiranModel->find($id),
            'validation' => \Config\Services::validation()
        ];
        return view('pegawai/edit_lembur', $data);
    }

    public function update($id) //FOTO REQUIRED
    {
        $rules = [
            'keterangan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Keterangan Wajib Diisi"
                ],
            ],
            'tanggal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Tanggal Wajib Dipilih"
                ],
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Deskripsi Wajib Diisi"
                ],
            ],
        ];

        if (!$this->validate($rules)) {

            $ketidakhadiranModel = new KetidakhadiranModel();
            $data = [
                'title' => 'Ubah Ajuan Perizinan',
                'ketidakhadiran' => $ketidakhadiranModel->find($id),
                'validation' => \Config\Services::validation()
            ];
            return view('pegawai/edit_lembur', $data);
        } else {

            $ketidakhadiranModel = new KetidakhadiranModel();

            $file = $this->request->getFile('file');
            if ($file->getError() == 4) {
                $nama_file = $this->request->getPost('file_nama');
            } else {
                $nama_file = $file->getRandomName();
                $file->move('file_lembur', $nama_file);
            }

            $ketidakhadiranModel->update($id, [
                'keterangan' => $this->request->getPost('keterangan'),
                'tanggal' => $this->request->getPost('tanggal'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'status_pengajuan' => 'Pending',
                'file' => $nama_file,
            ]);

            session()->setFlashdata('sukses', 'Ajuan absensi berhasil diubah');

            return redirect()->to(base_url('pegawai/lembur'));
        }
    }

    public function delete($id) //Delete foreign / referece first then the later
    {
        $ketidakhadiranModel = new KetidakhadiranModel();

        $ketidakhadiran = $ketidakhadiranModel->find($id);
        if ($ketidakhadiran) {
            $ketidakhadiranModel->where('id_pegawai', $id)->delete();
            $ketidakhadiranModel->delete($id);
        }
        session()->setFlashdata('sukses', 'Data Ajuan berhasil dihapus');
        return redirect()->to(base_url('pegawai/lembur'));          //ask deez
    }
}
