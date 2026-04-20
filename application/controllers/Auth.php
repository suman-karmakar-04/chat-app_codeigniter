<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    }

    // Redirect if already logged in
    private function redirect_if_logged_in() {
        if ($this->session->userdata('user_id')) {
            redirect('chat');
        }
    }

    // ─── Login ───────────────────────────────────────────────────────────────
    public function index() {
        $this->redirect_if_logged_in();
        $this->login();
    }

    public function login() {
        $this->redirect_if_logged_in();

        $data = [
            'title'  => 'Login — ChatApp',
            'error'  => null,
        ];

        if ($this->input->post()) {
            $login    = $this->security->xss_clean($this->input->post('login'));
            $password = $this->input->post('password');

            $user = $this->User_model->login($login, $password);
            if ($user) {
                $this->session->set_userdata([
                    'user_id'  => $user->id,
                    'username' => $user->username,
                    'avatar'   => $user->avatar,
                    'email'    => $user->email,
                ]);
                redirect('chat');
            } else {
                $data['error'] = 'Invalid username/email or password. <a href="' . base_url('auth/register') . '">Register?</a>';
            }
        }

        $this->load->view('auth/login', $data);
    }

    // ─── Register ────────────────────────────────────────────────────────────
    public function register() {
        $this->redirect_if_logged_in();

        $data = [
            'title'   => 'Register — ChatApp',
            'error'   => null,
            'success' => null,
        ];

        if ($this->input->post()) {
            $username = trim($this->security->xss_clean($this->input->post('username')));
            $email    = trim($this->security->xss_clean($this->input->post('email')));
            $password = $this->input->post('password');
            $confirm  = $this->input->post('confirm_password');

            // Validation
            if (strlen($username) < 3 || strlen($username) > 30) {
                $data['error'] = 'Username must be between 3 and 30 characters.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $data['error'] = 'Please enter a valid email address.';
            } elseif (strlen($password) < 6) {
                $data['error'] = 'Password must be at least 6 characters.';
            } elseif ($password !== $confirm) {
                $data['error'] = 'Passwords do not match.';
            } elseif ($this->User_model->username_exists($username)) {
                $data['error'] = 'Username is already taken.';
            } elseif ($this->User_model->email_exists($email)) {
                $data['error'] = 'Email is already registered.';
            } else {
                // Handle avatar upload
                $avatar = 'default.png';
                if (!empty($_FILES['avatar']['name'])) {
                    $this->load->library('upload', [
                        'upload_path'   => FCPATH . 'assets/uploads/avatars/',
                        'allowed_types' => 'jpg|jpeg|png|gif|webp',
                        'max_size'      => 2048,
                        'encrypt_name'  => true,
                    ]);
                    if ($this->upload->do_upload('avatar')) {
                        $avatar = $this->upload->data('file_name');
                    }
                }

                $user_id = $this->User_model->register([
                    'username' => $username,
                    'email'    => $email,
                    'password' => $password,
                    'avatar'   => $avatar,
                    'status'   => 'offline',
                ]);

                $data['success'] = 'Account created! <a href="' . base_url('auth/login') . '">Login now →</a>';
            }
        }

        $this->load->view('auth/register', $data);
    }

    // ─── Logout ──────────────────────────────────────────────────────────────
    public function logout() {
        $user_id = $this->session->userdata('user_id');
        if ($user_id) {
            $this->User_model->update_status($user_id, 'offline');
        }
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
