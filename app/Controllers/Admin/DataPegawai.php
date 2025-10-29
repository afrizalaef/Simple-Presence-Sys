<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PegawaiModel;
use App\Models\UserModel;
use App\Models\InfoPresensiModel;
use App\Models\JabatanModel;
use App\Models\RoleModel;

class DataPegawai extends BaseController
{

    function __construct()
    {
        helper(['url', 'form']);
    }

    public function index()
    {
        $pegawaiModel = new PegawaiModel();

        // $data = [                                    //Old Data - UNUSED
        //     'title' => 'Data Pegawai',
        //     'pegawai' => $pegawaiModel->findAll()
        // ];

        $data = [
            'title' => 'Data Pegawai',
            'pegawai' => $pegawaiModel
                ->select('pegawai.*, info_presensi.nama_lokasi AS lokasi_presensi, jabatan.jabatan AS HomeJabatan')
                ->join('info_presensi', 'info_presensi.id = pegawai.info_presensi', 'left')
                ->join('jabatan', 'pegawai.jabatan = jabatan.id', 'left')
                ->findAll()
        ];

        return view('admin/data_pegawai/data_pegawai', $data);
    }

    public function detail($id)
    {
        $pegawaiModel = new PegawaiModel();
        $info_presensi = new InfoPresensiModel();
        $jabatan_model = new JabatanModel();
        $roleModel = new RoleModel();

        $pegawai = $pegawaiModel
            ->select('pegawai.*, users.status, info_presensi.nama_lokasi AS lokasi_presensi, role.role AS nama_role, jabatan.jabatan')
            ->join('users', 'users.id_pegawai = pegawai.id', 'left')
            ->join('info_presensi', 'info_presensi.id = pegawai.info_presensi', 'left')
            ->join('role', 'role.id = users.role', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan', 'left')
            ->where('pegawai.id', $id)
            ->first();

        $data = [
            'title' => 'Detail Pegawai',
            'pegawai' => $pegawai,

            // 'info_presensi' => $info_presensi->findAll(),
            // 'jabatan' => $jabatan_model->orderBy('jabatan', 'ASC')->findAll(),
            // 'role' => $roleModel->orderBy('role', 'ASC')->findAll(),
            // 'status' => 
            // 'pegawai' => $pegawaiModel->detailPegawai($id), OLD pegawai
        ];
        // dd($pegawai);
        return view('admin/data_pegawai/detail', $data);
    }

    //Tambah Data Pegawai
    public function create()
    {
        $info_presensi = new InfoPresensiModel();
        $jabatan_model = new JabatanModel();
        $roleModel = new RoleModel();
        $data = [
            'title' => 'Tambah Data Pegawai',
            'info_presensi' => $info_presensi->findAll(),
            'jabatan' => $jabatan_model->orderBy('jabatan', 'ASC')->findAll(),
            'role' => $roleModel->orderBy('role', 'ASC')->findAll(),
            'validation' => \Config\Services::validation()
        ];
        // dd($data);
        return view('admin/data_pegawai/create', $data);
    }

    //Buat NIP (UUID) Untuk Pegawai sebagai Pembeda + Akurasi Referensi Direktori Foto
    public function generateNIP($role)
    {
        //cari prefix yg sesuai
        $prefixMap = [
            'Pegawai' => 'PEG',
            'Pejabat' => 'VIP',
            'Admin' => 'ADM',
        ];

        $prefix = $prefixMap[$role] ?? 'UNK'; //Fallback if role not match

        $pegawaiModel = new PegawaiModel();
        $latest = $pegawaiModel
            ->like('nip', $prefix . '-', 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $latest_nip = $latest ? $latest['nip'] : $prefix . '-000';
        $nip_number = (int) substr($latest_nip, 4); // skip prefix and dash
        $nip_number++;

        return $prefix . '-' . str_pad($nip_number, 3, '0', STR_PAD_LEFT);
    }

    public function store()
    {
        $rules = [
            'nama' => [
                'rules' => 'required|is_unique[pegawai.nama]',
                'errors' => [
                    'required' => "Nama Pegawai Wajib Diisi",
                    'is_unique' => "Nama Pegawai Sudah Ada"
                ],
            ],
            'jenis_kelamin' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Jenis Kelamin Wajib Dipilih"
                ],
            ],
            'jabatan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Jabatan Wajib Diisi"
                ],
            ],
            'info_presensi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Lokasi Presensi Wajib Diisi"
                ],
            ],
            'no_hp' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Nomor Handphone Wajib Diisi"
                ],
            ],
            // Photo Requirement Deavtivated
            // 'foto' => [
            //     'rules' => 'uploaded[foto]|max_size[foto,10240]|mime_in[foto,image/png,image/jpeg,image/jpg]',
            //     'errors' => [
            //         'uploaded' => "File Foto Wajib Diupload",
            //         'max_size' => "Ukuran foto melebihi 10MB",
            //         'mime_in' => "Jenis file tidak didukung"
            //     ],
            // ],
            'username' => [
                'rules' => 'required|is_unique[jabatan.jabatan]', //formerly [jabatan.jabatan]
                'errors' => [
                    'required' => "Username Wajib Diisi",
                    'is_unique' => "Username Sudah Ada Di Database"
                ],
            ],
            'password' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Password Wajib Diisi"
                ],
            ],
            'cpassword' => [
                'rules' => 'required|matches[password]',
                'errors' => [
                    'required' => "Konfirmasi Password Wajib Diisi",
                    'matches' => "Field Tidak Sesuai Dengan Password"
                ],
            ],
            'role' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Role Wajib Diisi"
                ],
            ],
            'alamat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Alamat Wajib Diisi"
                ],
            ],

        ];

        if (!$this->validate($rules)) {
            $info_presensi = new InfoPresensiModel();
            $jabatan_model = new JabatanModel();
            $roleModel = new RoleModel();
            $data = [
                'title' => 'Tambah Data Pegawai',
                'info_presensi' => $info_presensi->findAll(),
                'jabatan' => $jabatan_model->orderBy('jabatan', 'ASC')->findAll(),
                'role' => $roleModel->orderBy('role', 'ASC')->findAll(),
                'validation' => \Config\Services::validation()
            ];
            echo view('admin/data_pegawai/create', $data);
            return;
        }

        //Ambil Role 
        $roleModel = new RoleModel();
        $roleId = $this->request->getPost('role');
        $role_data = $roleModel->find($roleId);
        $role_name = $role_data['role'];
        $nip_baru = $this->generateNIP($role_name);

        $pegawaiModel = new PegawaiModel();
        $pegawaiModel->insert([
            'nip' => $nip_baru,
            'nama' => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
            'jabatan' => $this->request->getPost('jabatan'),
            'info_presensi' => $this->request->getPost('info_presensi'),
            'foto' => '',
            'weekend_allowed' => $this->request->getPost('weekend_allowed') ? 1 : 0,
        ]);

        $id_pegawai = $pegawaiModel->insertID(); // formerly nip

        $foto = $this->request->getFile('foto');

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            //take file extension
            $ext = $foto->getClientExtension();

            //nip+id as name
            $nama_foto = $nip_baru . '_' . $id_pegawai . '.' . $ext;

            //file dir
            $foto->move('profile', $nama_foto);

            //refresh db with new photo name
            $pegawaiModel->update($id_pegawai, ['foto' => $nama_foto]);
        }

        //save user

        $userModel = new userModel();
        $userModel->insert([
            'id_pegawai' => $id_pegawai,
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'status' => 'Aktif',
            'role' => $roleId       //$this->request->getPost('role'),
            // 'weekend_allowed' => $this->request->getPost('weekend_allowed') ? 1 : 0 //PENDING
        ]);

        session()->setFlashdata('sukses', 'Data Pegawai berhasil ditambahkan');

        return redirect()->to(base_url('admin/data_pegawai'));
    }

    //Role tidak boleh diganti saat edit (yakali sudden promotion)
    public function edit($id)
    {
        $info_presensi = new InfoPresensiModel();
        $jabatan_model = new JabatanModel();
        $roleModel = new RoleModel();
        $pegawaiModel = new PegawaiModel();

        //Join table
        $pegawai = $pegawaiModel
            ->select('pegawai.*, users.username, users.password, users.status, users.role AS user_role, info_presensi.nama_lokasi AS lokasi_presensi, role.id AS role_id_role, role.role, jabatan.id AS nama_jabatan, jabatan.jabatan')
            ->join('users', 'users.id_pegawai = pegawai.id', 'left')
            ->join('info_presensi', 'info_presensi.id = pegawai.info_presensi', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan', 'left')
            ->join('role', 'role.id = users.role', 'left')
            ->where('pegawai.id', $id)
            ->first();

        $data = [
            'title' => 'Ubah Data Pegawai',
            'pegawai' => $pegawai,
            // 'pegawai' => $pegawaiModel->editPegawai($id),
            'info_presensi' => $info_presensi->findAll(),
            'jabatan' => $jabatan_model->orderBy('jabatan', 'ASC')->findAll(),
            'role' => $roleModel->orderBy('role', 'ASC')->findAll(),
            'validation' => \Config\Services::validation()
        ];

        // dd($data);

        return view('admin/data_pegawai/edit', $data);
    }

    public function update($id) //FOTO REQUIRED disabled
    {
        $rules = [
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Nama Pegawai Wajib Diisi"
                ],
            ],
            'jenis_kelamin' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Jenis Kelamin Wajib Dipilih"
                ],
            ],
            'jabatan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Jabatan Wajib Diisi"
                ],
            ],
            'info_presensi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Lokasi Presensi Wajib Diisi"
                ],
            ],
            'no_hp' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Nomor Handphone Wajib Diisi"
                ],
            ],
            'foto' => [
                'rules' => 'max_size[foto,10240]|mime_in[foto,image/png,image/jpeg,image/jpg]',
                'errors' => [
                    'max_size' => "Ukuran foto melebihi 10MB",
                    'mime_in' => "Jenis file tidak didukung"
                ],
            ],
            'username' => [
                'rules' => 'required', //formerly [jabatan.jabatan]g - newest user.username
                'errors' => [
                    'required' => "Username Wajib Diisi"
                ],
            ],
            // 'role' => [
            //     'rules' => 'required|integer',
            //     'errors' => [
            //         'required' => "Role Wajib Diisi"
            //     ],
            // ],
            'alamat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => "Alamat Wajib Diisi"
                ],
            ],

        ];

        if (!$this->validate($rules)) {

            $pegawaiModel = new PegawaiModel();
            $info_presensi = new InfoPresensiModel();
            $jabatan_model = new JabatanModel();
            $roleModel = new RoleModel();
            $userModel = new UserModel();

            $data = [
                'title' => 'Ubah Data Pegawai',
                'pegawai' => $pegawaiModel->editPegawai($id),
                'info_presensi' => $info_presensi->findAll(),
                'jabatan' => $jabatan_model->orderBy('jabatan', 'ASC')->findAll(),
                'role' => $roleModel->orderBy('role', 'ASC')->findAll(),
                'validation' => \Config\Services::validation()
            ];

            return view('admin/data_pegawai/edit', $data);
        }

        $roleModel = new RoleModel();
        $userModel = new UserModel();
        $pegawaiModel = new PegawaiModel();

        $roleId = $this->request->getPost('role');
        $role_data = $roleModel->find($roleId);

        // if (!$role_data) {
        //     session()->setFlashdata('error', 'Role tidak ditemukan');
        //     return redirect()->back()->withInput();
        // }

        // $role_name = $role_data['role'];

        //Optional : Only generate new NIP if the role is changed and different prefix is needed
        $pegawai = $pegawaiModel->find($id);
        if (!$pegawai) {
            session()->setFlashdata('error', 'Data pegawai tidak ditemukan');
            return redirect()->back()->withInput();
        }

        // $existingNip = $pegawai['nip'];
        // $expectedPrefix = substr($this->generateNIP($role_name), 0, 3);
        // $nip_baru = (strpos($existingNip, $expectedPrefix) !== 0)
        //     ? $this->generateNIP($role_name)
        //     : $existingNip;

        //Foto Stuff
        $foto = $this->request->getFile('foto');
        $nama_foto = $pegawai['foto'];

        // if ($foto && $foto->isValid() && !$foto->hasMoved()) {

        //     $ext = $foto->getClientExtension();
        //     $nama_foto_baru = $nip_baru . '_' . $id . '.' . $ext;

        //     //delete old photo data
        //     if (!empty($pegawai['foto']) && file_exists('profile/' . $pegawai['foto']) && $pegawai['foto'] !== $nama_foto_baru) {
        //         unlink('profile/' . $pegawai['foto']);
        //     }

        //     $foto->move('profile', $nama_foto_baru, true);

        //     $nama_foto = $nama_foto_baru;
        // }

        $pegawaiModel->update($id, [
            // 'nip' => $nip_baru,
            'nama' => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
            'jabatan' => $this->request->getPost('jabatan'),
            'info_presensi' => $this->request->getPost('info_presensi'),
            'foto' => $nama_foto,

            //maybe add status + role?

            // 'nip' => $nip_baru
        ]);

        if ($this->request->getPost('password') == '') {
            $password = $this->request->getPost('password_old');
        } else {
            $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $userModel
            ->where('id_pegawai', $id) //id_pegawai formerly nip
            ->set([
                'username' => $this->request->getPost('username'),
                'password' => $password,
                'status' => $this->request->getPost('status'),
                // 'role' => $this->request->getPost('role'),
            ])
            ->update();

        session()->setFlashdata('sukses', 'Data Pegawai berhasil diubah');

        return redirect()->to(base_url('admin/data_pegawai'));
    }

    public function delete($id)
    {
        $pegawaiModel = new PegawaiModel();
        $userModel = new UserModel();

        $pegawai = $pegawaiModel->find($id);
        if ($pegawai) {
            $userModel->where('id_pegawai', $id)->delete();
            $pegawaiModel->delete($id);
            session()->setFlashdata('sukses', 'Data Pegawai berhasil dihapus');

            return redirect()->to(base_url('admin/data_pegawai'));
        }
    }
}
