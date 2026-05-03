<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class IBZoneController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Group_model');
        $this->load->model('IBZone_model');
        $this->load->helper('mt5_helper');
		// Check if the user is logged in (i.e., if 'user_id' session is set)
		if (!$this->session->userdata('admin_id')) {
			// Redirect to login page if user is not logged in
			redirect('admin/login');
		}
    }
    
    public function index() {
        $group_list =  $this->Group_model->get_list();
        $commission_list =  $this->IBZone_model->get_level_commssion_data();
        $data['page_title'] = 'IB Configuration || Trading CRM || Vibes Melody';
        $data['group_list'] = $group_list;
        $data['commission_list'] = $commission_list;
        // echo '<pre>'; print_r($commission_list);die;
        $this->load->view('admin/ib-zone/list', $data);
    }
    public function updateCommission(){
        $id = $this->input->post('id');
        $level = $this->input->post('level');
        $group_id = $this->input->post('group_id');
        $commission = $this->input->post('commission');
        $deposit_commission = $this->input->post('deposit_commission');
        if($id == 0){
            $inserData = array('group_id' => $group_id,'level' => $level, 'commission' => $commission,'deposit_commission' => $deposit_commission);
            $insert = $this->IBZone_model->add_commision($inserData);
            if ($insert) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }else if($level > 0 && $level <= 10){
            $update = $this->IBZone_model->update_commision($id, $commission,$deposit_commission);
            if ($update) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }else{
            echo json_encode(['status' => 'error']);
        }
    }
    public function masterIbConfigurationPage() {
        $group_list =  $this->Group_model->get_list();
        $commission_list =  $this->IBZone_model->get_master_level_commssion_data();
        $data['page_title'] = 'Master IB Configuration || Trading CRM || Vibes Melody';
        $data['group_list'] = $group_list;
        $data['commission_list'] = $commission_list;
        // echo '<pre>'; print_r($commission_list);die;
        $this->load->view('admin/master-ib-zone/list', $data);
    }
    public function updateMasterCommission(){
        $id = $this->input->post('id');
        $group_id = $this->input->post('group_id');
        $commission = $this->input->post('commission');
        if($id == 0){
            $inserData = array('group_id' => $group_id, 'commission' => $commission);
            $insert = $this->IBZone_model->add_master_commision($inserData);
            if ($insert) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }else{
            $update = $this->IBZone_model->update_master_commision($id, $commission);
            if ($update) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
    }
}