<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdminController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('Admin_model');
        $this->load->model('User_model');
        $this->load->model('Payment_model');
        $this->load->model('Deposit_model');
        $this->load->model('Withdraw_model');
		// Check if the user is logged in (i.e., if 'user_id' session is set)
		if (!$this->session->userdata('admin_id')) {
			// Redirect to login page if user is not logged in
			redirect('admin/login');
		}
    }
    
    public function index() {
        // Get specific session data;
        $dashboardData = $this->getDashboardData();
        $data['page_title'] = 'Admin Dashboard || Trading CRM || Vibes Melody';
        $data['dashboardData'] = $dashboardData;
        // echo '<pre>';print_r($data);die;
        $this->load->view('admin/dashboard', $data);
    }
    public function getDashboardData(){
        $clint_counts = $this->Admin_model->getClientCounts();
        $deposit_sum = $this->Admin_model->getDepositSum();
        $withdraw_sum = $this->Admin_model->getWithdrawalSum();
        $transaction_counts = $this->Admin_model->getTransactionCount();
        $data = array('clint_counts' => $clint_counts, 'deposit_sum' => $deposit_sum, 'withdraw_sum' => $withdraw_sum, 'transaction_counts' => $transaction_counts);
        // echo '<pre>';print_r($data);die;
        return $data;
    }
    public function clientList(){
        $clint_list = $this->Admin_model->get_client_list();
        $data['page_title'] = 'Admin Dashboard || Trading CRM || Vibes Melody';
        $data['clint_list'] = $clint_list;
        // echo '<pre>';print_r($data);die;
        $this->load->view('admin/reports/client-list', $data);
    }
    public function doClientLogin($user_id){
        $user = $this->Admin_model->get_client_by_user_id($user_id);

        if ($user) {
            // Store user info in session
            $this->session->set_userdata('user_id', $user['id']);
            $this->session->set_userdata('email', $user['email']);
            $this->session->set_userdata('full_name', $user['full_name']);
            $this->session->set_userdata('isAdmin', false);

            // Redirect to dashboard or home
            redirect('dashboard');
        } else {
            // Invalid credentials
            $this->session->set_flashdata('error', 'Invalid email or password.');
            redirect('admin/client-list');
        }
    }
    public function getClientInfo(){
        $user_id = $this->input->post('user_id');
        $personal_details = $this->Admin_model->get_client_personal_details_by_user_id($user_id);
        $bank_details = $this->Admin_model->get_client_bank_details_by_user_id($user_id);
        $wallet_details = $this->Payment_model->get_crypto_payment_methods_by_user_id($user_id);
        echo json_encode(array( 'personal_details' => $personal_details, 'bank_details' => $bank_details, 'wallet_details' => $wallet_details));
    }
    public function getAllTransactions(){
        $deposit_list =  $this->Deposit_model->get_list();
        $data['page_title'] = 'Transaction Details || Trading CRM || Vibes Melody';
        $data['deposit_list'] = $deposit_list;
        // echo '<pre>';print_r($data);die;
        $this->load->view('admin/reports/transaction', $data);
    }
    public function getAllWithdrawal(){
        $withdraw_list =  $this->Withdraw_model->get_list();
        // return $withdraw_list;
        echo json_encode(['data' => $withdraw_list]);
    }
}