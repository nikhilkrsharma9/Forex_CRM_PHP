<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DepositController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('Group_model');
        $this->load->model('Deposit_model');
        $this->load->model('IBZone_model');
		// Check if the user is logged in (i.e., if 'user_id' session is set)
		if (!$this->session->userdata('admin_id')) {
			// Redirect to login page if user is not logged in
			redirect('admin/login');
		}
    }
    
    public function index() {
        $deposit_list =  $this->Deposit_model->get_list();
        $data['page_title'] = 'Deposit List || Trading CRM || Vibes Melody';
        $data['deposit_list'] = $deposit_list;
        // echo '<pre>'; print_r($data);die;
        $this->load->view('admin/deposit/list', $data);
    }
    public function updateStatus(){
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $deposit_details = $this->Deposit_model->get_deposit_details_by_id($id);
        $MT5Account = $deposit_details['MT5Account'];
        $deposit_amount = $deposit_details['deposit_amount'];
        $user_id = $deposit_details['user_id'];
        $response = make_deposit_balance($MT5Account, $deposit_amount);
        if ($response) {
            $update = $this->Deposit_model->update_status($id, $status);
            if ($update){
                $this->calculateDepositBonus($id);
                echo json_encode('Status upadded Successfully');
            }else{
                echo json_encode('Something went wrong. Please try again');
            }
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
    public function pendingDeposits() {
        $deposit_list =  $this->Deposit_model->get_pending_list();
        $data['page_title'] = 'Pending Deposit List || Trading CRM || Vibes Melody';
        $data['deposit_list'] = $deposit_list;
        // echo '<pre>'; print_r($data);die;
        $this->load->view('admin/deposit/list', $data);
    }
    public function calculateDepositBonus($id){
        $deposit_details = $this->Deposit_model->get_deposit_details_by_id($id);
        $MT5Account = $deposit_details['MT5Account'];
        $deposit_amount = $deposit_details['deposit_amount'];
        $user_id = $deposit_details['user_id'];
        $levelMembers = $this->IBZone_model->getUpperTenLevelMembers($user_id);
        foreach($levelMembers as $level => $levelMemberUserId){
            $levelCommissionPerLot = $this->IBZone_model->get_level_per_deposit_commission($level, $user_id);
            $commission = ((int)$deposit_amount/100)*(int)($levelCommissionPerLot);
            // echo $level.'--'.$levelMemberUserId.'--'.$levelCommissionPerLot.'--'.$commission.'<br />';
            $insertData = array(
                'user_id' => $levelMemberUserId,
                'deposit_id' => $id,
                'levelMemberUserId' => $user_id,
                'levelMemberMT5Account' => $MT5Account,
                'level' => $level,
                'commission' => $commission,
                'deposit_amount' => $deposit_amount,
            );
            // echo '<pre>';print_r($insertData);
            $this->IBZone_model->insert_deposit_commision($insertData);
          
        }
        // echo '<pre>'; print_r($levelMembers);die;
    }
}