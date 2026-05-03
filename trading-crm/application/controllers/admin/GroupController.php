<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GroupController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('Group_model');
		// Check if the user is logged in (i.e., if 'user_id' session is set)
		if (!$this->session->userdata('admin_id')) {
			// Redirect to login page if user is not logged in
			redirect('admin/login');
		}
    }
    
    public function index() {
        $list =  $this->Group_model->get_list();
        $mt5groups = get_group_list();
        $mt5groups = $mt5groups['lstGroups'];
        $data['page_title'] = 'Group List || Trading CRM || Vibes Melody';
        $data['list'] = $list;
        $data['mt5groups'] = $mt5groups;
        // echo '<pre>'; print_r($data);die;
        $this->load->view('admin/group/list', $data);
    }
    public function add(){
        $group_name = $this->input->post('group_name');
        $allias_name = $this->input->post('allias_name');
        $is_allias_exist = $this->Group_model->is_allias_exist($group_name, $allias_name);
        if ($is_allias_exist){
            $this->session->set_flashdata('error', 'This allias name already exists!');
            redirect('admin/group-list');
        }
        $inserData = array('group_name' => $group_name, 'allias_name' => $allias_name);
        $insert = $this->Group_model->insert($inserData);
        if ($insert){
            $this->session->set_flashdata('success', 'Group Added Successfully!');
            redirect('admin/group-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/group-list');
        }
    }
    public function updateStatus(){
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $update = $this->Group_model->update_status($id, $status);
        if ($update){
            $this->session->set_flashdata('success', 'Group status updated Successfully!');
            redirect('admin/group-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/group-list');
        }
    }
    public function changeReferral(){
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $update = $this->Group_model->update_referral_status($id, $status);
        if ($update){
            $this->session->set_flashdata('success', 'Group Referral status updated Successfully!');
            redirect('admin/group-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/group-list');
        }
    }
    public function update(){
        $id = $this->input->post('gid');
        $group_name = $this->input->post('group_name');
        $allias_name = $this->input->post('allias_name');
        $is_allias_exist = $this->Group_model->is_allias_exist($group_name, $allias_name);
        if ($is_allias_exist){
            $this->session->set_flashdata('error', 'This allias name already exists!');
            redirect('admin/group-list');
        }
        $data = array('group_name' => $group_name, 'allias_name' => $allias_name);
        $update = $this->Group_model->update($id, $data);
        if ($update){
            $this->session->set_flashdata('success', 'Group updated Successfully!');
            redirect('admin/group-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/group-list');
        }
    }
    public function delete($id){
        $delete = $this->Group_model->delete($id);
        if ($delete){
            $this->session->set_flashdata('success', 'Group deleted Successfully!');
            redirect('admin/group-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/group-list');
        }
    }
}