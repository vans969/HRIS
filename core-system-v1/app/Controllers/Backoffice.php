<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Controllers\BaseController;
use App\Models\LoginLogModel;

class Backoffice extends BaseController
{
    protected $userModel;
    protected $loginLogModel;
    protected $helpers = ['form', 'url'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->userModel = new UserModel();
        $this->loginLogModel = new LoginLogModel();
    }

    public function index()
    {
        $data['title'] = 'Login Page';
        return view('v_login', $data);
    }


    public function login()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            // return redirect()->to(base_url('Backoffice'))->withInput()->with('validation', $validation);
            return redirect()->to('https://ieps.solar-archipelago.id/');
        }
        return $this->_login();
    }


    private function _login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        // var_dump($username);
        // die;

        $user = $this->userModel->where('username', $username)->first();
        // $user = $this->userModel->getUserBypermision($username);

        if ($user) {
            if ($user['status'] == 1) {
                if (password_verify($password, $user['password'])) {

                    $sessionData = [
                        'id_role'    => $user['id_role'],
                        'nama_user'  => $user['nama_user'],
                        'id_user'    => $user['id_user'],
                        'id_unit'    => $user['id_unit'],
                        'id_dept'    => $user['id_dept'],
                        'id_jabatan' => $user['id_jabatan'],
                        'login'      => true
                    ];

                    session()->regenerate(true);
                    session()->set($sessionData);

                    // Simpan log login
                    $idLog = $this->loginLogModel->saveLogin($user['id_user']);

                    session()->set('login_log_id', $idLog);


                    session()->set($sessionData);
                    return redirect()->to(base_url('Home'));
                }
                session()->setFlashdata('message', 'Wrong Password');
                return redirect()->to(base_url('Backoffice'));
            }
            session()->setFlashdata('message', 'Account Not Active');
            return redirect()->to(base_url('Backoffice'));
        }
        session()->setFlashdata('message', 'Username not found');
        return redirect()->to(base_url('Backoffice'));
    }

    public function validateapp($username)
    {
        helper('encryption');
        $username = decrypt_url($username);

        $user = $this->userModel->where('username', $username)->first();


        if ($user) {
            if ($user['status'] == 1) {
                $sessionData = [
                    'id_role'    => $user['id_role'],
                    'nama_user'  => $user['nama_user'],
                    'id_user'    => $user['id_user'],
                    'id_unit'    => $user['id_unit'],
                    'id_jabatan' => $user['id_jabatan'],
                    'login'      => true
                ];
                session()->set($sessionData);
                return redirect()->to(base_url('Home'));
            } else {
                session()->setFlashdata('message', '<div class="alert alert-danger">Akun ini belum aktif</div>');
                return redirect()->to('https://ieps.solar-archipelago.id/');
            }
        } else {
            // die;
            session()->setFlashdata('message', '<div class="alert alert-danger">Username tidak terdaftar</div>');
            return redirect()->to('https://ieps.solar-archipelago.id/');
        }
    }

    public function logout()
    {
        $session = session();

        $idUser = $session->get('id_user');
        $idLog  = $session->get('login_log_id');

        // Update log logout
        if ($idUser && $idLog) {
            $this->loginLogModel->saveLogout($idLog, $idUser);
        }

        $session->destroy();

        return redirect()->to('https://ieps.solar-archipelago.id/')
            ->with('message', 'Thank You');
    }
}
