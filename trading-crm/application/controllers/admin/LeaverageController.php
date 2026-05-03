<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LeaverageController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('Leaverage_model');
		// Check if the user is logged in (i.e., if 'user_id' session is set)
		if (!$this->session->userdata('admin_id')) {
			// Redirect to login page if user is not logged in
			redirect('admin/login');
		}
    }
    
    public function index() {
        $list =  $this->Leaverage_model->get_list();
        $data['page_title'] = 'Leaverage List || Trading CRM || Vibes Melody';
        $data['list'] = $list;
        $this->load->view('admin/leaverage/list', $data);
    }
    public function add(){
        $value = $this->input->post('lvalue');
        $name = $this->input->post('lname');

        $inserData = array('value' => $value, 'name' => $name);
        $insert = $this->Leaverage_model->insert($inserData);
        if ($insert){
            $this->session->set_flashdata('success', 'Leaverage Added Successfully!');
            redirect('admin/leaverage-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/leaverage-list');
        }
    }
    public function updateStatus(){
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $update = $this->Leaverage_model->update_status($id, $status);
        if ($update){
            $this->session->set_flashdata('success', 'Leaverage status updated Successfully!');
            redirect('admin/leaverage-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/leaverage-list');
        }
    }
    public function update(){
        $id = $this->input->post('lid');
        $value = $this->input->post('lvalue');
        $name = $this->input->post('lname');
        $data = array('value' => $value, 'name' => $name);
        $update = $this->Leaverage_model->update($id, $data);
        if ($update){
            $this->session->set_flashdata('success', 'Leaverage updated Successfully!');
            redirect('admin/leaverage-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/leaverage-list');
        }
    }
    public function delete($id){
        $delete = $this->Leaverage_model->delete($id);
        if ($delete){
            $this->session->set_flashdata('success', 'Leaverage deleted Successfully!');
            redirect('admin/leaverage-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/leaverage-list');
        }
    }
}