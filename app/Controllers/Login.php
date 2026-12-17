<?php

namespace App\Controllers;

use App\Models\LoginModel;
use App\Models\RoleModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Login extends BaseController
{
    public function index()
    {
        $validation = [
            'validation' => service('validation')
        ];
        return view('login', $validation);
    }

    public function login_action()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            $data_validate['validation'] = $this->validator;
            return view('login', $data_validate);
        } else {
            $session = session();
            $loginModel = new LoginModel;
            $roleModel = new RoleModel;  //added

            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');
            $usernameCek = $loginModel->where('username', $username)->first();

            if ($usernameCek) {
                $password_db = $usernameCek['password'];
                $passwordCek = password_verify($password, $password_db);

                if ($passwordCek) { //learn this and below

                    $roleData = $roleModel->find($usernameCek['role']); //Added
                    $roleName = $roleData['role'] ?? 'UNKNOWN';

                    $session_data = [
                        'username' => $usernameCek['username'],
                        'logged_in' => TRUE,
                        'role_id' => $usernameCek['role'],
                        'role' => $roleName, //added
                        'id_pegawai' => $usernameCek['id_pegawai'], //username cek formely id
                    ];
                    $session->set($session_data);

                    switch ($usernameCek['role']) {
                        case "2":
                            return redirect()->to('admin/home');
                        case "4":
                            return redirect()->to('employee/home');
                        case "3":
                            return redirect()->to('pejabat/home');
                        default:
                            $session->setFlashdata('pesan', 'Akun belum terdaftar / tidak terdeteksi');
                            return redirect()->to('/');
                    }
                } else {
                    $session->setFlashdata('pesan', 'Password salah, silahkan coba lagi');
                    return redirect()->to('/');
                }
            } else {
                $session->setFlashdata('pesan', 'Username salah, silahkan coba lagi');
                return redirect()->to('/');
            }
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }
}
