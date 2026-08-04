<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EmployeeModel;
use App\Models\UserModel;
use App\Models\AttendanceInfoModel;
use App\Models\PositionModel;
use App\Models\RoleModel;

class EmployeeData extends BaseController
{

    function __construct()
    {
        helper(['url', 'form']);
    }

    public function index()
    {
        $employeeModel = new EmployeeModel();

        $data = [
            'title' => 'Data Pegawai',
            'pegawai' => $employeeModel
                ->select('pegawai.*, info_presensi.nama_lokasi AS lokasi_presensi, jabatan.jabatan AS HomeJabatan')
                ->join('info_presensi', 'info_presensi.id = pegawai.info_presensi', 'left')
                ->join('jabatan', 'pegawai.jabatan = jabatan.id', 'left')
                ->findAll()
        ];

        return view('admin/employees/data_pegawai', $data);
    }

    public function detail($id)
    {
        $employeeModel = new EmployeeModel();
        $attendanceInfo = new AttendanceInfoModel();
        $positionModel = new PositionModel();
        $roleModel = new RoleModel();

        $pegawai = $employeeModel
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
        ];
        return view('admin/employees/detail', $data);
    }

    //Add Employee Data
    public function create()
    {
        $attendanceInfo = new AttendanceInfoModel();
        $positionModel = new PositionModel();
        $roleModel = new RoleModel();
        $data = [
            'title' => 'Tambah Data Pegawai',
            'info_presensi' => $attendanceInfo->findAll(),
            'jabatan' => $positionModel->orderBy('jabatan', 'ASC')->findAll(),
            'role' => $roleModel->orderBy('role', 'ASC')->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/employees/create', $data);
    }

    //Generate NIP (UUID) as Employee Identifier + Photo Directory Reference Accuracy
    public function generateNIP($role)
    {
        //find matching prefix
        $prefixMap = [
            'Pegawai' => 'PEG',
            'Pejabat' => 'VIP',
            'Admin' => 'ADM',
        ];

        $prefix = $prefixMap[$role] ?? 'UNK'; //Fallback if role not match

        $employeeModel = new EmployeeModel();
        $latest = $employeeModel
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
            $attendanceInfo = new AttendanceInfoModel();
            $positionModel = new PositionModel();
            $roleModel = new RoleModel();
            $data = [
                'title' => 'Tambah Data Pegawai',
                'info_presensi' => $attendanceInfo->findAll(),
                'jabatan' => $positionModel->orderBy('jabatan', 'ASC')->findAll(),
                'role' => $roleModel->orderBy('role', 'ASC')->findAll(),
                'validation' => \Config\Services::validation()
            ];
            echo view('admin/employees/create', $data);
            return;
        }

        //Get Role
        $roleModel = new RoleModel();
        $roleId = $this->request->getPost('role');
        $role_data = $roleModel->find($roleId);
        $role_name = $role_data['role'];
        $nip_baru = $this->generateNIP($role_name);

        $employeeModel = new EmployeeModel();
        $employeeModel->insert([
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

        $id_pegawai = $employeeModel->insertID(); // formerly nip

        $foto = $this->request->getFile('foto');

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            //take file extension
            $ext = $foto->getClientExtension();

            //nip+id as name
            $nama_foto = $nip_baru . '_' . $id_pegawai . '.' . $ext;

            //file dir
            $foto->move('profile', $nama_foto);

            //refresh db with new photo name
            $employeeModel->update($id_pegawai, ['foto' => $nama_foto]);
        }

        //save user

        $userModel = new userModel();
        $userModel->insert([
            'id_pegawai' => $id_pegawai,
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'status' => 'Aktif',
            'role' => $roleId
        ]);

        session()->setFlashdata('success', 'Data Pegawai berhasil ditambahkan');

        return redirect()->to(base_url('admin/employees'));
    }

    //Role cannot be changed during edit
    public function edit($id)
    {
        $attendanceInfo = new AttendanceInfoModel();
        $positionModel = new PositionModel();
        $roleModel = new RoleModel();
        $employeeModel = new EmployeeModel();

        //Join table
        $pegawai = $employeeModel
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
            'info_presensi' => $attendanceInfo->findAll(),
            'jabatan' => $positionModel->orderBy('jabatan', 'ASC')->findAll(),
            'role' => $roleModel->orderBy('role', 'ASC')->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('admin/employees/edit', $data);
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
                'rules' => 'required',
                'errors' => [
                    'required' => "Username Wajib Diisi"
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

            $employeeModel = new EmployeeModel();
            $attendanceInfo = new AttendanceInfoModel();
            $positionModel = new PositionModel();
            $roleModel = new RoleModel();
            $userModel = new UserModel();

            $data = [
                'title' => 'Ubah Data Pegawai',
                'pegawai' => $employeeModel->getEditEmployee($id),
                'info_presensi' => $attendanceInfo->findAll(),
                'jabatan' => $positionModel->orderBy('jabatan', 'ASC')->findAll(),
                'role' => $roleModel->orderBy('role', 'ASC')->findAll(),
                'validation' => \Config\Services::validation()
            ];

            return view('admin/employees/edit', $data);
        }

        $roleModel = new RoleModel();
        $userModel = new UserModel();
        $employeeModel = new EmployeeModel();

        $roleId = $this->request->getPost('role');
        $role_data = $roleModel->find($roleId);

        //Optional : Only generate new NIP if the role is changed and different prefix is needed
        $pegawai = $employeeModel->find($id);
        if (!$pegawai) {
            session()->setFlashdata('error', 'Data pegawai tidak ditemukan');
            return redirect()->back()->withInput();
        }

        //Photo handling
        $foto = $this->request->getFile('foto');
        $nama_foto = $pegawai['foto'];

        $employeeModel->update($id, [
            'nama' => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
            'jabatan' => $this->request->getPost('jabatan'),
            'info_presensi' => $this->request->getPost('info_presensi'),
            'foto' => $nama_foto,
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
            ])
            ->update();

        session()->setFlashdata('success', 'Data Pegawai berhasil diubah');

        return redirect()->to(base_url('admin/employees'));
    }

    public function delete($id)
    {
        $employeeModel = new EmployeeModel();
        $userModel = new UserModel();

        $pegawai = $employeeModel->find($id);
        if ($pegawai) {
            $userModel->where('id_pegawai', $id)->delete();
            $employeeModel->delete($id);
            session()->setFlashdata('success', 'Data Pegawai berhasil dihapus');

            return redirect()->to(base_url('admin/employees'));
        }
    }
}
