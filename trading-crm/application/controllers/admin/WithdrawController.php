<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class WithdrawController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('Group_model');
        $this->load->model('Withdraw_model');
		// Check if the user is logged in (i.e., if 'user_id' session is set)
		if (!$this->session->userdata('admin_id')) {
			// Redirect to login page if user is not logged in
			redirect('admin/login');
		}
    }
    
    public function index() {
        $withdraw_list =  $this->Withdraw_model->get_list();
        $data['page_title'] = 'Withdraw List || Trading CRM || Vibes Melody';
        $data['withdraw_list'] = $withdraw_list;
        // echo '<pre>'; print_r($data);die;
        $this->load->view('admin/withdraw/list', $data);
    }
    public function updateStatus(){
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $deposit_details = $this->Withdraw_model->get_withdraw_details_by_id($id);
        $MT5Account = $deposit_details['MT5Account'];
        $withdraw_amount = $deposit_details['withdraw_amount'];
        if($status == 'Approved'){
            $response = make_withdraw_balance($MT5Account, $withdraw_amount);
        }else{
            $response = true;
        }
        if ($response) {
            $update = $this->Withdraw_model->update_status($id, $status);
            if ($update){
                echo json_encode('Status upadded Successfully');
            }else{
                echo json_encode('Something went wrong. Please try again');
            }
        }
    }
    public function pendingWithdrwal() {
        $withdraw_list =  $this->Withdraw_model->get_pending_list();
        $data['page_title'] = 'Pending Withdraw List || Trading CRM || Vibes Melody';
        $data['withdraw_list'] = $withdraw_list;
        // echo '<pre>'; print_r($data);die;
        $this->load->view('admin/withdraw/list', $data);
    }
}