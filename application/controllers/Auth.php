<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function login() {
        // If already logged in, redirect to dashboard
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run()) {
                $email    = $this->input->post('email');
                $password = $this->input->post('password');

                $user = $this->User_model->login($email, $password);

                if ($user) {
                    $session_data = array(
                        'user_id' => $user->id,
                        'email' => $user->email,
                        'full_name' => $user->full_name,
                        'role' => isset($user->role) ? $user->role : 'admin',
                        'logged_in' => TRUE
                    );
                    $this->session->set_userdata($session_data);
                    
                    // Redirect based on role
                    $role = isset($user->role) ? $user->role : 'admin';
                    if ($role == 'user') {
                        redirect('user/dashboard');
                    } else {
                        redirect('dashboard');
                    }
                } else {
                    $this->session->set_flashdata('error', 'Invalid email or password');
                }
            }
        }

        $this->load->view('auth/modern_login');
    }

    public function register() {
        // If already logged in, redirect to dashboard
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
            $this->form_validation->set_rules('role', 'User Type', 'required|in_list[admin,user]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|callback_password_strength');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

            if ($this->form_validation->run()) {
                $plain_password = $this->input->post('password');
                $data = array(
                    'full_name' => $this->input->post('full_name'),
                    'email'     => $this->input->post('email'),
                    'phone'     => $this->input->post('phone'),
                    'role'      => $this->input->post('role'),
                    'password'  => $plain_password
                );

                if ($this->User_model->register($data)) {
                    $this->session->set_flashdata('success', 'Registration successful! Please login.');
                    redirect('auth/login');
                } else {
                    $this->session->set_flashdata('error', 'Registration failed. Please try again.');
                }
            }
        }

        $this->load->view('auth/modern_register');
    }

    public function password_strength($password) {
        if (!preg_match('/[a-z]/', $password)) {
            $this->form_validation->set_message('password_strength', 'Password must contain at least 1 lowercase letter.');
            return FALSE;
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $this->form_validation->set_message('password_strength', 'Password must contain at least 1 uppercase letter.');
            return FALSE;
        }
        if (!preg_match('/[0-9!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) {
            $this->form_validation->set_message('password_strength', 'Password must contain at least 1 number or special character.');
            return FALSE;
        }
        return TRUE;
    }

    public function logout() {
        $this->session->unset_userdata(array('user_id', 'email', 'full_name', 'logged_in'));
        $this->session->set_flashdata('success', 'You have been logged out successfully');
        redirect('auth/login');
    }

    public function forgot_password() {
        if ($this->input->post()) {
            $email = $this->input->post('email');
            $user  = $this->User_model->get_user_by_email($email);
            if ($user) {
                $token = bin2hex(random_bytes(32));
                $this->db->delete('password_resets', array('email' => $email));
                $this->db->insert('password_resets', array('email' => $email, 'token' => $token));
                // Store token in session so user can reset (no email server needed)
                $this->session->set_flashdata('reset_token', $token);
                $this->session->set_flashdata('reset_email', $email);
                $this->session->set_flashdata('success', 'Reset link generated. Click below to reset your password.');
                redirect('auth/forgot_password');
            } else {
                $this->session->set_flashdata('error', 'No account found with that email.');
            }
        }
        $this->load->view('auth/forgot_password');
    }

    public function reset_password($token) {
        $reset = $this->db->get_where('password_resets', array('token' => $token))->row();
        if (!$reset) {
            $this->session->set_flashdata('error', 'Invalid or expired reset link.');
            redirect('auth/forgot_password');
        }
        if ($this->input->post()) {
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|callback_password_strength');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
            if ($this->form_validation->run()) {
                $this->db->where('email', $reset->email)->update('users', array('password' => $this->input->post('password')));
                $this->db->delete('password_resets', array('token' => $token));
                $this->session->set_flashdata('success', 'Password reset successfully! Please login.');
                redirect('auth/login');
            }
        }
        $data['token'] = $token;
        $data['email'] = $reset->email;
        $this->load->view('auth/reset_password', $data);
    }
}
