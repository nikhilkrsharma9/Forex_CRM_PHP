<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AuthController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('Admin_model');
    }
	public function index(){
        $data['page_title'] = 'Login || Trading CRM || Vibes Melody';
		$this->load->view('admin/auth/login',$data);
	}
	public function doLogin() {
        // Set validation rules
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Validation failed, reload the form with errors
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/login');
        } else {
            // Retrieve user data from database
            $email = $this->input->post('email');
            $password = $this->input->post('password');

            $user = $this->Admin_model->get_user_by_email($email);

            // if ($user && password_verify($password, $user['password'])) {
            if ($user) {
                // Store user info in session
                $this->session->set_userdata('admin_id', $user['id']);
                $this->session->set_userdata('admin_email', $user['email']);
                $this->session->set_userdata('admin_name', $user['full_name']);
                $this->session->set_userdata('isAdmin', true);

                // Redirect to dashboard or home
                redirect('admin/dashboard');
            } else {
                // Invalid credentials
                $this->session->set_flashdata('error', 'Invalid email or password.');
                redirect('admin/login');
            }
        }
    }
    public function changePassword()
    {
        // Require login
        if (!$this->session->userdata('isAdmin')) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        }

        // Validation
        $this->form_validation->set_rules('new_password', 'New Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[new_password]');

        if ($this->form_validation->run() == FALSE) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => 'error',
                    'message' => strip_tags(validation_errors())
                ]));
        }

        $admin_id = $this->session->userdata('admin_id');
        $new_password = $this->input->post('new_password');

        // Hash the new password before saving
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

        // Update password
        $this->Admin_model->update_password($admin_id, $hashed_password);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => 'success',
                'message' => 'Password updated successfully'
            ]));
    }
	public function logout() {
        // Clear session data
        $this->session->unset_userdata('admin_id');
        $this->session->unset_userdata('admin_email');
        $this->session->unset_userdata('admin_name');
        $this->session->sess_destroy();

        redirect('admin/login');
    }
}
