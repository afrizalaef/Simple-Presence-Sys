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

    function __construct() //filler when empty -> set_value
    {
        helper(['url', 'form']);
    }

    public function index()
    {
        $pegawaiModel = new PegawaiModel();

        // $data = [                                    //Old Data
        //     'title' => 'Data Pegawai',
        //     'pegawai' => $pegawaiModel->findAll()
        // ];

        $data = [
            'title' => 'Data Pegawai',
            'pegawai' => $pegawaiModel
                ->select('pegawai.*, info_presensi.nama_lokasi AS lokasi_presensi')
                ->join('info_presensi', 'info_presensi.id = pegawai.info_presensi', 'left')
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
            ->select('pegawai.*, users.status, info_presensi.nama_lokasi AS lokasi_presensi, role.role, jabatan.jabatan')
            ->join('users', 'users.id_pegawai = pegawai.id', 'left')
            ->join('info_presensi', 'info_presensi.id = pegawai.info_presensi', 'left')
            ->join('role', 'role.id = pegawai.role_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan', 'left')
            ->where('pegawai.id', $id)
            ->first();

        $data = [
            'title' => 'Detail Pegawai',
            'pegawai' => $pegawai,

            'info_presensi' => $info_presensi->findAll(),
            'jabatan' => $jabatan_model->orderBy('jabatan', 'ASC')->findAll(),
            'role' => $roleModel->orderBy('role', 'ASC')->findAll(),

            // 'pegawai' => $pegawaiModel->detailPegawai($id), OLD pegawai
        ];
        return view('admin/data_pegawai/detail', $data);
    }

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
        return view('admin/data_pegawai/create', $data);
    }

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

    public function store() //is_unique optional?
    {
        $rules = [
            'nama' => [
                'rules' => 'required|is_unique[pegawai.nama]', //formerly [jabatan.jabatan]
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
        } else {

            //Ambil Role 
            $roleModel = new RoleModel();
            $roleId = $this->request->getPost('role');
            $role_data = $roleModel->find($roleId);

            // dd($roleId, $role_data);

            $role_name = $role_data['role'];        //null empty array error, role data empty

            // $role_name = $role_data ? $role_data['role'] : 'Pegawai'; // Default = Pegawai, if not found -- OLD

            $nip_baru = $this->generateNIP($role_name);

            $foto = $this->request->getFile('foto');
            if ($foto->getError() == 4) {
                $nama_foto = '';
            } else {
                //Name Thy Photos - Based UUID
                $nama_foto = $foto->getRandomName();
                $foto->move('profile', $nama_foto);
            }
            //saving dir

            $pegawaiModel = new PegawaiModel();
            $pegawaiModel->insert([
                'nip' => $nip_baru,
                'nama' => $this->request->getPost('nama'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'alamat' => $this->request->getPost('alamat'),
                'no_hp' => $this->request->getPost('no_hp'),
                'jabatan' => $this->request->getPost('jabatan'),
                'info_presensi' => $this->request->getPost('info_presensi'),
                'foto' => $nama_foto,
                'weekend_allowed' => $this->request->getPost('weekend_allowed') ? 1 : 0,
            ]);

            $id_pegawai = $pegawaiModel->insertID(); // formerly nip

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
    }

    public function edit($id) //Edit Weekend
    {
        $info_presensi = new InfoPresensiModel();
        $jabatan_model = new JabatanModel();
        $roleModel = new RoleModel();
        $pegawaiModel = new PegawaiModel();

        //Join table
        $pegawai = $pegawaiModel
            ->select('pegawai.*, users.username, users.password, users.status, users.role AS user_role, info_presensi.nama_lokasi AS lokasi_presensi, role.role, jabatan.jabatan')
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

        return view('admin/data_pegawai/edit', $data);
    }

    public function update($id) //FOTO REQUIRED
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
            'role' => [
                'rules' => 'required|integer',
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
        } else {

            $roleModel = new RoleModel();
            $userModel = new UserModel();
            $pegawaiModel = new PegawaiModel();

            $roleId = $this->request->getPost('role');

            $role_data = $roleModel->find($roleId);

            // dd($roleId);

            if (!$role_data) {     //added
                session()->setFlashdata('error', 'Role tidak ditemukan');
                return redirect()->back()->withInput();
            }

            $role_name = $role_data['role'];            //error array empty - broke probably bcz used on UUID customization?

            //Optional : Only generate new NIP if the role is changed and different prefix is needed
            $pegawai = $pegawaiModel->find($id);
            if (!$pegawai) {      //added
                session()->setFlashdata('error', 'Data pegawai tidak ditemukan');
                return redirect()->back()->withInput();
            }

            $existingNip = $pegawai['nip'];
            $expectedPrefix = substr($this->generateNIP($role_name), 0, 3);

            if (strpos($existingNip, $expectedPrefix) !== 0) {
                $nip_baru = $this->generateNIP($role_name);
            } else {
                $nip_baru = $existingNip;
            }

            //Foto Stuff
            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                $nama_foto = $foto->getRandomName(); // Can be improved by combining UUID and Names + Role or else
                $foto->move('profile', $nama_foto);
            } else {
                $nama_foto = $this->request->getPost('foto_lama');
            }

            $pegawaiModel->update($id, [
                'nip' => $nip_baru,
                'nama' => $this->request->getPost('nama'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'alamat' => $this->request->getPost('alamat'),
                'no_hp' => $this->request->getPost('no_hp'),
                'jabatan' => $this->request->getPost('jabatan'),
                'info_presensi' => $this->request->getPost('info_presensi'),
                'foto' => $nama_foto,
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
                    'role' => $this->request->getPost('role'),
                ])
                ->update();

            session()->setFlashdata('sukses', 'Data Pegawai berhasil diubah');

            return redirect()->to(base_url('admin/data_pegawai'));
        }
    }

    public function delete($id) //Delete foreign / referece first then the later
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
