<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserController extends CI_Controller {
    private $user_id;
	public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Leaverage_model');
        $this->load->model('Group_model');
        $this->load->model('Payment_model');
        $this->load->model('IBUser_model');
        $this->load->model('IBZone_model');
        $this->load->helper('mt5_helper');
        $this->load->library('upload');
        $this->load->library('phpmailer_lib');
		// Check if the user is logged in (i.e., if 'user_id' session is set)
		if (!$this->session->userdata('user_id')) {
			// Redirect to login page if user is not logged in
			redirect('login');
		}
        $this->user_id = $this->session->userdata('user_id');
    }
    
    public function index() {
        // Get specific session data
        // $user_list = $this->User_model->get_user_details_list();
        $userDeatils = [];
        // foreach ($user_list as $key => $value) {
        //     $account_details = $this->User_model->get_user_details_by_mt5account($value['MT5Account']);
        //     if ($account_details){
        //         $userDeatils [] = $value;
        //         $MT5Account = $value['MT5Account'];
        //         $user_info = get_user_info($MT5Account);
        //         // echo '<pre>';print_r($user_info);
        //         $available_balance = $user_info['Balance'];
        //         $equity = $user_info['Equity'];
        //         $userDeatils[$key]['account_details'] = $account_details;
        //         $userDeatils[$key]['available_balance'] = $available_balance;
        //         $userDeatils[$key]['equity'] = $equity;
        //     }
        // }
        // die;
        $data['page_title'] = 'Dashboard || Trading CRM || Vibes Melody';
        $data['user_list'] = $userDeatils;
        // echo '<pre>'; print_r($data);die;
        $this->load->view('front/dashboard', $data);
    }
    public function openNewAccountPage(){
        $leaverage_list = $this->Leaverage_model->get_active_list();
        $group_list = $this->Group_model->get_active_list();
        $user_list = $this->User_model->get_user_details_list();
        $userDeatils = [];
        foreach ($user_list as $key => $value) {
            $account_details = $this->User_model->get_user_details_by_mt5account($value['MT5Account']);
            if ($account_details){
                $userDeatils [] = $value;
                $MT5Account = $value['MT5Account'];
                $user_info = get_user_info($MT5Account);
                $available_balance = $user_info['Balance'];
                $equity = $user_info['Equity'];
                $userDeatils[$key]['account_details'] = $account_details;
                $userDeatils[$key]['available_balance'] = $available_balance;
                $userDeatils[$key]['equity'] = $equity;
            }
        }
        $data['page_title'] = 'Dashboard || Trading CRM || Vibes Melody';
        $data['leaverage_list'] = $leaverage_list;
        $data['group_list'] = $group_list;
        $data['user_list'] = $userDeatils;
        // echo '<pre>';print_r($data);die;
        $this->load->view('front/financial-operation/account', $data);
    }
    public function addNewAccount(){
        $user_id = $this->session->userdata('user_id');
        $fname = $this->input->post('first_name');
        $lname = $this->input->post('last_name');
        $leaverage_id = $this->input->post('leaverage_id');
        $group_id = $this->input->post('group_id');
        $leaverage_name = $this->Leaverage_model->get_leaverage_name_by_id($leaverage_id);
        $group_name = $this->Group_model->get_group_name_by_id($group_id);
        $lastMt5Account = $this->User_model->getLastMT5Account();
        $MT5Account = '93001';
        if ($lastMt5Account){
            $MT5Account = $lastMt5Account+1;
        }
        $insertData = array(
            'user_id' => $user_id,
            'leaverage_id' => $leaverage_id,
            'group_id' => $group_id,
            'fname' => $fname,
            'lname' => $lname,
            'MT5Account' => $MT5Account
        );
        // echo $leaverage_name.'---'.$group_name.'<br>';
        // echo '<pre>';print_r($insertData);die;
        $userData = array(
            "Manager_Index" => 1,
            "MT5Account" => $MT5Account,
            "Master_Pwd" => "",
            "Investor_Pwd" => "",
            "Name" => $fname,
            "lName" => $lname,
            "Email" => "testa1@gamil.com",
            "Phone" => "123456",
            "Address" => "delhi",
            "City" => "delhi",
            "Country" => "In",
            "State" => "delhi",
            "Zip_Code" => "284303",
            "Balance" => "0",
            "Leverage" => $leaverage_id,
            "Group_Name" => $group_name
        );
        // echo '<pre>';print_r($userData);die;

        // Call the helper function to add the user
        $response = add_mt5_user($userData);
        // echo '<pre>';print_r($response);die;
        // Check the response
        if ($response['Message'] != '') {
            // echo "Failed to add user: " . $response['Message'];
            $this->session->set_flashdata('error', $response['Message']);
            redirect('open-new-account');
        } else {
            $insertData['Master_Pwd'] = $response['Master_Pwd'];
            $insertData['Investor_Pwd'] = $response['Investor_Pwd'];
            $this->User_model->add_user($insertData);
            $this->session->set_flashdata('success', 'User added successfully!');
            redirect('open-new-account');
        }
    }
    public function depositPage(){
        $user_list = $this->User_model->get_user_list();
        $paymethod = $this->Payment_model->get_active_list();
        $deposit_list = $this->User_model->deposit_list();
        $data['page_title'] = 'Deposit || Trading CRM || Vibes Melody';
        $data['user_list'] = $user_list;
        $data['paymethod'] = $paymethod;
        $data['deposit_list'] = $deposit_list;
        $data['MT5Account'] = '';
        // echo '<pre>';print_r($data);die;
        $this->load->view('front/financial-operation/deposit', $data);
    }
    public function depositPageWithId($MT5Account){
        $user_list = $this->User_model->get_user_list();
        $paymethod = $this->Payment_model->get_active_list();
        $deposit_list = $this->User_model->deposit_list();
        $data['page_title'] = 'Deposit || Trading CRM || Vibes Melody';
        $data['user_list'] = $user_list;
        $data['paymethod'] = $paymethod;
        $data['deposit_list'] = $deposit_list;
        $data['MT5Account'] = $MT5Account;
        // echo '<pre>';print_r($data);die;
        $this->load->view('front/financial-operation/deposit', $data);
    }
    public function addDeposit(){
        $MT5Account = $this->input->post('account');
        $payment_method = $this->input->post('payment_method');
        $deposit_amount = $this->input->post('deposit_amount');
        $user_id = $this->session->userdata('user_id');
        $file = $_FILES['proof_image'];
        // print_r($file);die;
        if (move_uploaded_file($_FILES['proof_image']['tmp_name'], './uploads/deposit/' . $_FILES['proof_image']['name'])) {
            $image = $_FILES['proof_image']['name'];
            // echo "File uploaded successfully!";
            $insertData = array(
                'user_id'   => $user_id,
                'MT5Account'   => $MT5Account,
                'deposit_amount'   => $deposit_amount,
                'deposit_inr'   => $deposit_amount * 80,
                'balance_amount'   => $deposit_amount,
                'payment_method_id'   => $payment_method,
                'image' => $image
            );
            // echo '<pre>'; print_r($insertData);die;
            $insert = $this->User_model->add_deposit_data($insertData);
            if($insert){
                $this->session->set_flashdata('success', 'Deposit details added successfully');
                redirect('deposit');
            }else{
                $this->session->set_flashdata('error', 'Something went wrong. Please try again');
                redirect('deposit');
            }
        } else {
            // echo "File upload failed!";
                $this->session->set_flashdata('error', 'Something went wrong. Please try again');
                redirect('deposit');
        }
        die;
        // Load the upload library
        $config['upload_path']   = './uploads/deposit/';  // Directory to save the uploaded image
        $config['allowed_types'] = 'jpg|jpeg|png';  // Allowed image types
        $config['max_size']      = 2048;  // Max size in KB
        $config['encrypt_name']  = TRUE;  // Encrypt the file name for better security
        

        $timestamp = time();
        // Get the original file name and extension
        $file_name = $_FILES['proof_image']['name'];
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);

        // Create a new file name with the timestamp
        $new_file_name = $timestamp . '.' . $file_ext;
        $config['file_name'] = $new_file_name;
        $this->load->library('upload', $config);
        
        if ($this->upload->do_upload('proof_image')) {
            // File uploaded successfully
            $uploadData = $this->upload->data();
            $imagePath = 'uploads/deposit/' . $uploadData['file_name'];
            $image = $uploadData['file_name'];
        
            // Prepare data to insert into the database
            $insertData = array(
                'user_id'   => $user_id,
                'MT5Account'   => $MT5Account,
                'deposit_amount'   => $deposit_amount,
                'deposit_inr'   => $deposit_amount * 80,
                'balance_amount'   => $deposit_amount,
                'payment_method_id'   => $payment_method,
                'image' => $image
            );
            // echo '<pre>'; print_r($insertData);die;
            $insert = $this->User_model->add_deposit_data($insertData);
            if($insert){
                $this->session->set_flashdata('success', 'Deposit details added successfully');
                redirect('deposit');
            }else{
                $this->session->set_flashdata('error', 'Something went wrong. Please try again');
                redirect('deposit');
            }
        }else{
            $error = $this->upload->display_errors();
            echo realpath($config['upload_path']);
            echo '<pre>';print_r($error);die;
            $this->session->set_flashdata('error', $error);
            redirect('deposit');
        }
    }
    public function profilePage(){
        $user_details = $this->User_model->get_user_by_id($this->user_id);
        $personal_details = $this->User_model->get_personal_details_by_user_id($this->user_id);
        $bank_details = $this->User_model->get_bank_details_by_user_id($this->user_id);
        $wallet_details = $this->Payment_model->get_crypto_payment_methods_by_user_id($this->user_id);
        $data['page_title'] = 'Profile Details || Trading CRM || Vibes Melody';
        $data['user_details'] = $user_details;
        $data['personal_details'] = $personal_details;
        $data['bank_details'] = $bank_details;
        $data['wallet_details'] = $wallet_details;
        // echo '<pre>';print_r($data);die;
        $this->load->view('front/profile/profile', $data);
    }
    public function updatePersonalInformation(){
		$fname = $this->input->post('fname');
		$lname = $this->input->post('lname');
		$dob = $this->input->post('dob');
		$contact_no = $this->input->post('contact_no');
		$education_level = $this->input->post('education_level');
		$is_employed = $this->input->post('is_employed');

        $uploadedImages = [];

        // Set the upload configuration for images
		$config['upload_path'] = './uploads/profile/';
		$config['allowed_types'] = 'jpg|png|gif|jpeg';
		$config['max_size'] = 2048;

        // Loop through each image input and upload if a file is selected
        for ($i = 1; $i <= 8; $i++) {
            $imageField = 'image' . $i;  // image1, image2, image3
            if (!empty($_FILES[$imageField]['name'])) {
                // Initialize the upload library for each image
                $this->upload->initialize($config);

                if ($this->upload->do_upload($imageField)) {
                    // On successful upload, store the uploaded file data
                    $uploadedData = $this->upload->data();
                    $uploadedImages[$imageField] = $uploadedData['file_name'];
                } else {
                    // Handle upload errors
					$this->session->set_flashdata('error', $this->upload->display_errors());
					redirect(base_url('profile'));
                    return;
                }
            }
        }
        $insertData = array(
            'fname' => $fname,
            'lname' => $lname,
            'dob' => $dob,
            'contact_no' => $contact_no,
            'education_level' => $education_level,
            'is_employed' => $is_employed
        );
        isset($uploadedImages['image1']) ? $insertData['id_proof'] = $uploadedImages['image1'] : '';
        isset($uploadedImages['image2']) ? $insertData['address_proof1'] = $uploadedImages['image2'] : '';
        isset($uploadedImages['image3']) ? $insertData['address_proof2'] = $uploadedImages['image3'] : '';

        $result = $this->User_model->update_personal_details($this->user_id,$insertData);

        if($result){
            $this->session->set_flashdata('success', 'Personal details updated successfully!');
            redirect(base_url('profile'));
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect(base_url('profile'));
        }
    }
    public function updateBankDetails(){
		$bank_name = $this->input->post('bank_name');
		$account_holder_name = $this->input->post('account_holder_name');
		$account_no = $this->input->post('account_no');
		$ifsc_code = $this->input->post('ifsc_code');
		$swift_code = $this->input->post('swift_code');
        $insertData = array(
            'bank_name' => $bank_name,
            'account_holder_name' => $account_holder_name,
            'account_no' => $account_no,
            'ifsc_code' => $ifsc_code,
            'swift_code' => $swift_code
        );

        $result = $this->User_model->update_bank_details($this->user_id,$insertData);

        if($result){
            $this->session->set_flashdata('success', 'Bank details updated successfully!');
            redirect(base_url('profile'));
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect(base_url('profile'));
        }
    }
    public function updateUserWallet(){
        $inputs = $this->input->post('wallet_address');
        foreach ($inputs as $key => $value){
            $payment_method_id = $key;
            $wallet_address = $value;
            $insertData = array('payment_method_id' => $payment_method_id, 'wallet_address' => $wallet_address);
            $result = $this->User_model->update_wallet_address($this->user_id,$insertData);
        }
        if($result){
            $this->session->set_flashdata('success', 'Wallet address updated successfully!');
            redirect(base_url('profile'));
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect(base_url('profile'));
        }
    }
    public function withdrawPage(){
        $user_list = $this->User_model->get_user_list();
        $withdraw_list = $this->User_model->withdraw_list();
        $payment_methods = $this->User_model->get_user_payment_methods();
        $data['page_title'] = 'Withdraw || Trading CRM || Vibes Melody';
        $data['user_list'] = $user_list;
        $data['paymethod'] = $payment_methods;
        $data['withdraw_list'] = $withdraw_list;
        $data['payment_methods'] = $payment_methods;
        $data['MT5Account'] = '';
        // echo '<pre>';print_r($payment_methods);die;
        $this->load->view('front/financial-operation/withdraw', $data);
    }
    public function withdrawPageWithId($MT5Account){
        $user_list = $this->User_model->get_user_list();
        $withdraw_list = $this->User_model->withdraw_list();
        $payment_methods = $this->User_model->get_user_payment_methods();
        $data['page_title'] = 'Withdraw || Trading CRM || Vibes Melody';
        $data['user_list'] = $user_list;
        $data['paymethod'] = $payment_methods;
        $data['withdraw_list'] = $withdraw_list;
        $data['payment_methods'] = $payment_methods;
        $data['MT5Account'] = $MT5Account;
        // echo '<pre>';print_r($payment_methods);die;
        $this->load->view('front/financial-operation/withdraw', $data);
    }
    public function addWithdraw(){
        $MT5Account = $this->input->post('account');
        $payment_method = $this->input->post('payment_method');
        $withdraw_amount = $this->input->post('withdraw_amount');
        $user_id = $this->session->userdata('user_id');

        $insertData = array(
            'user_id'   => $user_id,
            'MT5Account'   => $MT5Account,
            'withdraw_amount'   => $withdraw_amount,
            'payment_method_id'   => $payment_method
        );
        // echo '<pre>'; print_r($insertData);die;
        // $response = make_withdraw_balance($MT5Account, $withdraw_amount);
        $insert = $this->User_model->add_withdraw_data($insertData);
        if($insert){
            $this->session->set_flashdata('success', 'Withdraw successfully');
            redirect('withdraw');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('withdraw');
        }
    }
    public function transferPage(){
        $user_list = $this->User_model->get_user_list();
        $transfer_list = $this->User_model->transfer_list();
        $data['page_title'] = 'Transfer || Trading CRM || Vibes Melody';
        $data['user_list'] = $user_list;
        $data['transfer_list'] = $transfer_list;
        $data['MT5Account'] = '';
        // echo '<pre>';print_r($transfer_list);die;
        $this->load->view('front/financial-operation/transfer', $data);
    }
    public function transferPageWithId($MT5Account){
        $user_list = $this->User_model->get_user_list();
        $transfer_list = $this->User_model->transfer_list();
        $data['page_title'] = 'Transfer || Trading CRM || Vibes Melody';
        $data['user_list'] = $user_list;
        $data['transfer_list'] = $transfer_list;
        $data['MT5Account'] = $MT5Account;
        // echo '<pre>';print_r($transfer_list);die;
        $this->load->view('front/financial-operation/transfer', $data);
    }
    public function addTransfer(){
        $from_account = $this->input->post('from_account');
        $to_account = $this->input->post('to_account');
        $transfer_amount = $this->input->post('transfer_amount');
        $user_id = $this->session->userdata('user_id');

        $insertData = array(
            'user_id'   => $user_id,
            'from_account'   => $from_account,
            'to_account'   => $to_account,
            'transfer_amount'   => $transfer_amount,
        );
        // echo '<pre>'; print_r($insertData);die;
        $response = make_withdraw_balance($from_account, $transfer_amount);
        make_deposit_balance($to_account, $transfer_amount);
        if ($response) {
            $insert = $this->User_model->add_transfer_data($insertData);
            if($insert){
                $this->session->set_flashdata('success', 'Transfer successfully');
                redirect('withdraw');
            }else{
                $this->session->set_flashdata('error', 'Something went wrong. Please try again');
                redirect('withdraw');
            }
        }
    }
    public function getDashboardData() {
        $account_list = $this->User_model->get_all_accounts_by_user_id();
        $user_count = 0;
        $available_balance = 0;
        $equity = 0;
        $total_deposit = $this->User_model->get_total_deposit();
        $total_withdraw = $this->User_model->get_total_withdraw();
        foreach ($account_list as $key => $account) {
            $user_count ++;
            $MT5Account = $account['MT5Account'];
            $user_info = get_user_info($MT5Account);
            $available_balance = $available_balance + $user_info['Balance'];
            $equity = $equity + $user_info['Equity'];
            // echo '<pre>'; print_r($user_info);
        }
        $data = array('user_count' => $user_count, 'equity' => $equity, 'available_balance' => $available_balance, 'total_deposit' => $total_deposit,'total_withdraw' => $total_withdraw);
        echo json_encode($data);
    }
    public function getAccounDetails() {
        $user_list = $this->User_model->get_user_details_list();
        $userDeatils = [];
        foreach ($user_list as $key => $value) {
            $account_details = $this->User_model->get_user_details_by_mt5account($value['MT5Account']);
            if ($account_details){
                $userDeatils [] = $value;
                $MT5Account = $value['MT5Account'];
                $user_info = get_user_info($MT5Account);
                // echo '<pre>';print_r($user_info);
                $available_balance = $user_info['Balance'];
                $equity = $user_info['Equity'];
                $userDeatils[$key]['account_details'] = $account_details;
                $userDeatils[$key]['available_balance'] = $available_balance;
                $userDeatils[$key]['equity'] = $equity;
            }
        }
        $data = array('userDeatils' => $userDeatils);
        echo json_encode($data);
    }
    public function getOpenTrades() {
        $user_list = $this->User_model->get_user_details_list();
        $openTrades = [];
        foreach ($user_list as $key => $value) {
            $MT5Account = $value['MT5Account'];
            $response = get_all_open_trade_by_account($MT5Account);
            // echo '<pre>'; print_r(sizeof($response));die;
            if (sizeof($response) > 0) {
                // Merge the non-empty array into the openTrades
                $arrayToMerge = $response['MT5Account'] ?? [];
                $openTrades = array_merge($openTrades ?? [], $arrayToMerge ?? []);
            }
        }
        // echo '<pre>';print_r($openTrades);die;
        $data = array('openTrades' => $openTrades);
        echo json_encode($data);
    }
    public function getCloseTrades() {
        $user_list = $this->User_model->get_user_details_list();
        $closeTrades = [];
        foreach ($user_list as $key => $value) {
            $MT5Account = $value['MT5Account'];
            $response = get_all_close_trade_by_account($MT5Account);    
            if (sizeof($response) > 0) {
                // Merge the non-empty array into the closeTrades
                $arrayToMerge = $response['MT5Account'] ?? [];
                $closeTrades = array_merge($closeTrades, $arrayToMerge);
            }
        }
        // echo '<pre>';print_r($closeTrades);die;
        $data = array('closeTrades' => $closeTrades);
        echo json_encode($data);
    }
    public function getUserBalanceByAccount(){
        $MT5Account = $this->input->post('selectedAccount');
        $userInfo = get_user_info($MT5Account);
        $balance = $userInfo['Balance'];
        // echo '<pre>';print_r($balance);die;
        echo json_encode($balance);
    }
    public function openIBNewAccountPage(){
        $ibAccount = $this->IBUser_model->get_ib_account_by_user_id($this->user_id);
        $masterIbAccount = $this->IBUser_model->get_master_ib_account_by_user_id($this->user_id);
        $data['page_title'] = 'Create IB Account  || Trading CRM || Vibes Melody';
        $data['ibAccount'] = $ibAccount;
        $data['masterIbAccount'] = $masterIbAccount;
        // echo '<pre>';print_r($data);die;
        $this->load->view('front/ib-account/create-account', $data);
    }
    public function addNewIBAccount(){
        $user_id = $this->session->userdata('user_id');
        $user = $this->User_model->get_user_by_id($user_id);
        $fname = $user['full_name'];
        $lname = '';
        $leaverage_id = $this->db->get('leaverage')->row()->id;
        $group_id = $this->db->get('groups')->row()->id;
        $group_name = $this->Group_model->get_group_name_by_id($group_id);
        $lastMt5Account = $this->User_model->getLastMT5Account();
        $MT5Account = '90001';
        if ($lastMt5Account){
            $MT5Account = $lastMt5Account+1;
        }
        $insertData = array(
            'user_id' => $user_id,
            'leaverage_id' => $leaverage_id,
            'group_id' => $group_id,
            'fname' => $fname,
            'lname' => $lname,
            'MT5Account' => $MT5Account,
            'isIbAccount' => 1
        );
        // echo $leaverage_name.'---'.$group_name.'<br>';
        // echo '<pre>';print_r($insertData);die;
        $userData = array(
            "Manager_Index" => 1,
            "MT5Account" => $MT5Account,
            "Master_Pwd" => "",
            "Investor_Pwd" => "",
            "Name" => $fname,
            "lName" => $lname,
            "Email" => "testa1@gamil.com",
            "Phone" => "123456",
            "Address" => "delhi",
            "City" => "delhi",
            "Country" => "In",
            "State" => "delhi",
            "Zip_Code" => "284303",
            "Balance" => "0",
            "Leverage" => $leaverage_id,
            "Group_Name" => $group_name
        );
        // echo '<pre>';print_r($userData);die;

        // Call the helper function to add the user
        $response = add_mt5_user($userData);
        // echo '<pre>';print_r($response);die;
        // Check the response
        if ($response['status'] == 'error') {
            echo "Failed to add user: " . $response['message'];
            $this->session->set_flashdata('error', $response['message']);
            redirect('partner-dashboard');
        } else {
            $insertData['Master_Pwd'] = $response['Master_Pwd'];
            $insertData['Investor_Pwd'] = $response['Investor_Pwd'];
            $this->User_model->add_user($insertData);
            $this->session->set_flashdata('success', 'IB Account Created successfully!');
            redirect('partner-dashboard');
        }
    }
    public function addNewMasterIBAccount(){
        $user_id = $this->session->userdata('user_id');
        $user = $this->User_model->get_user_by_id($user_id);
        $fname = $user['full_name'];
        $lname = '';
        $leaverage_id = $this->db->get('leaverage')->row()->id;
        $group_id = $this->db->get('groups')->row()->id;
        $group_name = $this->Group_model->get_group_name_by_id($group_id);
        $lastMt5Account = $this->User_model->getLastMT5Account();
        $MT5Account = '90001';
        if ($lastMt5Account){
            $MT5Account = $lastMt5Account+1;
        }
        $insertData = array(
            'user_id' => $user_id,
            'leaverage_id' => $leaverage_id,
            'group_id' => $group_id,
            'fname' => $fname,
            'lname' => $lname,
            'MT5Account' => $MT5Account,
            'isMasterIbAccount' => 1
        );
        // echo $leaverage_name.'---'.$group_name.'<br>';
        // echo '<pre>';print_r($insertData);die;
        $userData = array(
            "Manager_Index" => 1,
            "MT5Account" => $MT5Account,
            "Master_Pwd" => "",
            "Investor_Pwd" => "",
            "Name" => $fname,
            "lName" => $lname,
            "Email" => "testa1@gamil.com",
            "Phone" => "123456",
            "Address" => "delhi",
            "City" => "delhi",
            "Country" => "In",
            "State" => "delhi",
            "Zip_Code" => "284303",
            "Balance" => "0",
            "Leverage" => $leaverage_id,
            "Group_Name" => $group_name
        );
        // echo '<pre>';print_r($userData);die;

        // Call the helper function to add the user
        $response = add_mt5_user($userData);
        // echo '<pre>';print_r($response);die;
        // Check the response
        if ($response['status'] == 'error') {
            echo "Failed to add user: " . $response['message'];
            $this->session->set_flashdata('error', $response['message']);
            redirect('partner-dashboard');
        } else {
            $insertData['Master_Pwd'] = $response['Master_Pwd'];
            $insertData['Investor_Pwd'] = $response['Investor_Pwd'];
            $this->User_model->add_user($insertData);
            $this->session->set_flashdata('success', 'IB Account Created successfully!');
            redirect('partner-dashboard');
        }
    }
    public function ibZoneDashboard() {
        $ibAccount = $this->IBUser_model->get_ib_account_by_user_id($this->user_id);
        $masterIbAccount = $this->IBUser_model->get_master_ib_account_by_user_id($this->user_id);
        // $MT5Account = $ibAccount['MT5Account'];
        // $user_info = get_user_info($MT5Account);
        // $available_balance = $user_info['Balance'];
        $data['page_title'] = 'Partner Dashboard || Trading CRM || Vibes Melody';
        $data['ibAccount'] = $ibAccount;
        $data['masterIbAccount'] = $masterIbAccount;
        // echo '<pre>'; print_r($data);die;
        $this->load->view('front/ib-account/dashboard', $data);
    }
    public function getPartnerDashboardData(){
        $ibAccount = $this->IBUser_model->get_ib_account_by_user_id($this->user_id);
        $MT5Account = $ibAccount['MT5Account'];
        $user_info = get_user_info($MT5Account);
        $available_balance = $user_info['Balance'];
        $commissionDetails = $this->IBZone_model->get_commision_details_by_userid($this->user_id);
        // echo '<pre>';print_r($commissionDetails);die;
        $total_commission = $total_volume = 0;
        foreach ($commissionDetails as $commission){
            $total_commission = $total_commission + $commission['commission'];
            $total_volume = $total_volume + $commission['lot'];
        }
        $masterCommissionDetails = $this->IBZone_model->get_master_commision_details_by_userid($this->user_id);
        // echo '<pre>';print_r($commissionDetails);die;
        $total_master_commission = $total_master_volume = 0;
        foreach ($masterCommissionDetails as $masterCommission){
            $total_master_commission = $total_master_commission + $masterCommission['commission'];
            $total_master_volume = $total_master_volume + $masterCommission['lot'];
        }
        $total_commission = number_format($total_commission, 2);
        $total_volume = number_format($total_volume, 2);
        $total_master_commission = number_format($total_master_commission, 2);
        $total_master_volume = number_format($total_master_volume, 2);
        $data = array('available_balance' => $available_balance,'total_commission' => $total_commission,'total_volume' => $total_volume,'total_master_commission' => $total_master_commission,'total_master_volume' => $total_master_volume);
        echo json_encode($data);
    }
    public function mt5PasswordChangePage($MT5Account){
        $loggedInUser = $this->user_id;
        $isSameUser = $this->User_model->get_userid_by_account($MT5Account);
        // echo $isSameUser;die;
        if($isSameUser == $loggedInUser){
            $accountDetails = $this->User_model->get_user_details_by_mt5account($MT5Account);
            $data['page_title'] = 'Change Password|| Trading CRM || Vibes Melody';
            $data['accountDetails'] = $accountDetails;
            // echo '<pre>';print_r($accountDetails);die;
            $this->load->view('front/profile/mt5-password', $data);
        }else{
            $this->session->set_flashdata('error', 'Invalid Account No');
            redirect('dashboard');
        }
    }
    public function masterIbConfig(){
        $masterIbAccount = $this->IBUser_model->get_master_ib_account_by_user_id($this->user_id);
        $group_list =  $this->IBZone_model->get_group_master_max_commission();
        $commission_list =  $this->IBZone_model->get_master_level_commssion_data_by_user($this->user_id);
        $data['page_title'] = 'Master IB Config  || Trading CRM || Vibes Melody';
        $data['masterIbAccount'] = $masterIbAccount;
        $data['group_list'] = $group_list;
        $data['commission_list'] = $commission_list;
        // echo '<pre>';print_r($data);die;
        $this->load->view('front/ib-account/master-ib-config', $data);
    }
    public function updateUUserMasterCommission(){
        $id = $this->input->post('id');
        $level = $this->input->post('level');
        $group_id = $this->input->post('group_id');
        $commission = $this->input->post('commission');
        if($id == 0){
            $inserData = array('group_id' => $group_id,'user_id' => $this->user_id,'level' => $level, 'commission' => $commission);
            $insert = $this->IBZone_model->add_user_master_commision($inserData);
            if ($insert) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }else if($id > 0 && $id < 10){
            $update = $this->IBZone_model->update_user_master_commision($id, $commission,$this->user_id);
            if ($update) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }else{
            echo json_encode(['status' => 'error']);
        }
    }
    public function createPreviousUser(){
        $this->db->select('account_details.*,groups.allias_name,groups.group_name');
        $this->db->from('account_details');
        $this->db->join('groups', 'account_details.group_id = groups.id');
        $this->db->order_by('groups.allias_name', 'ASC');
        $query = $this->db->get();
        $user_list = $query->result_array();
        foreach ($user_list as $key => $value) {
            // echo '<pre>';print_r($value);
            $userData = array(
                "Manager_Index" => 1,
                "MT5Account" => $value['MT5Account'],
                "Master_Pwd" => "",
                "Investor_Pwd" => "",
                "Name" => $value['fname'],
                "lName" => $value['lname'],
                "Email" => "testa1@gamil.com",
                "Phone" => "123456",
                "Address" => "delhi",
                "City" => "delhi",
                "Country" => "In",
                "State" => "delhi",
                "Zip_Code" => "284303",
                "Balance" => "0",
                "Leverage" => $value['leaverage_id'],
                "Group_Name" => $value['group_name']
            );
            add_mt5_user($userData);
        }
        die;
    }
    public function mail(){
        $to_email = 'mdminhaj045@gmail.com';
        $subject = 'Activation email';
        $message = 'Activation email';
        $token = bin2hex(random_bytes(50));
        $token = $token;
        $username = 'Md Minhaj Ansari';
        $data['token'] = $token;  // Pass the token to the view
        $data['username'] = $username;  // Pass the username to the view
        // $message = $this->load->view('email_templates/activation_email_template', $data, TRUE);
        // Prepare email details
        $to_email = $to_email; // Get this from user input
        $activation_link = base_url()."/activate-account/".$token; // Generate token and link
        
        $email_body = $this->load->view('email_templates/activation_email_template', [
            'username' => $username,
            'email' => $to_email,
            'password' => '12345678',
            'activation_link' => $activation_link
        ], TRUE);
        $this->load->view('email_templates/activation_email_template', [
            'username' => $username,
            'email' => $to_email,
            'password' => '12345678',
            'activation_link' => $activation_link
        ]);
        // echo "<pre>$email_body</pre>";
        // die(); 
        $to_email = escapeshellarg($to_email);
        // $email_body = escapeshellarg($email_body);
        $encoded_email_body = base64_encode($email_body);
        $command = escapeshellcmd("python ./scripts/mail.py {$to_email} {$encoded_email_body}");
        $output = shell_exec($command);
        // Check the result of the email sending
        echo $output;
    }

}