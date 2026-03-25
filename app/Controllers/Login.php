<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\Login_model;

class Login extends Controller
{

    // model
    protected $login_model;
    protected $session;

    function __construct()
    {
        $this->login_model = new Login_model();
        $this->session = session();
    }

    public function index()
    {
        $data = array();
        if (isset($_GET['e'])) {
            if ($_GET['e'] == 'wp') {
                $data['error'] = "Can't Login. Wrong username or password!";
            } else if ($_GET['e'] == 'wy') {
                $data['error'] = "Can't Login. What are you trying to do?";
            }
        }
        // $this->load->view('login_page', $data);
        return view('login_page', $data);
    }

    function getToken($length)
    {
        $token = "";
        $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $codeAlphabet .= "abcdefghijklmnopqrstuvwxyz";
        $codeAlphabet .= "0123456789";
        $max = strlen($codeAlphabet); // edited

        for ($i = 0; $i < $length; $i++) {
            $token .= $codeAlphabet[random_int(0, $max - 1)];
        }

        return $token;
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if ($username && $password) {

            $cek_user = $this->login_model->cek_login($username, $password);

            if (!empty($cek_user)) {

                $token = $this->getToken(10);
                $upd_token = $this->login_model->update_token($cek_user[0]->id, $token);

                if (empty($upd_token)) {

                    date_default_timezone_set('Asia/Jakarta');

                    $menu = $this->login_model->load_menu($cek_user[0]->role);

                    $this->session->set('auth_login', $cek_user[0]);
                    $this->session->set('menu', $menu);
                    $this->session->set('token', $token);

                    return redirect()->to('/dashboard');
                } else {

                    return redirect()->to('/login?e=wy');
                }
            } else {

                return redirect()->to('/login?e=wp');
            }
        } else {

            return redirect()->to('/login?e=wy');
        }
    }

    function logout()
    {
        if ($this->session->get('auth_login')) {
            $this->session->destroy();
        }

        return redirect()->to('/login');
    }
}
