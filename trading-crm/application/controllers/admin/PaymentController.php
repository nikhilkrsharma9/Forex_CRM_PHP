<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PaymentController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('Payment_model');
		// Check if the user is logged in (i.e., if 'user_id' session is set)
		if (!$this->session->userdata('admin_id')) {
			// Redirect to login page if user is not logged in
			redirect('admin/login');
		}
    }
    
    public function index() {
        $list =  $this->Payment_model->get_list();
        $data['page_title'] = 'Payment Methods List || Trading CRM || Vibes Melody';
        $data['list'] = $list;
        $this->load->view('admin/payment/list', $data);
    }
    public function add(){
        $type = $this->input->post('method_type');
        if($type == 'bank'){
            $this->form_validation->set_rules('bank_name', 'Bank Name', 'required|min_length[3]');
            $this->form_validation->set_rules('account_holder_name', 'Account Holder Name');
            $this->form_validation->set_rules('ifsc_code', 'Password', 'required');
            $this->form_validation->set_rules('account_no', 'Password', 'required');
            $inserData = array(
                'name' => $this->input->post('payment_name'),
                'type' => $type,
                'bank_name' => $this->input->post('bank_name'),
                'account_holder_name' => $this->input->post('account_holder_name'),
                'ifsc_code' => $this->input->post('ifsc_code'),
                'account_no' => $this->input->post('account_no')
        );
        }else if($type == 'crypto'){
            $this->form_validation->set_rules('wallet_address', 'Wallet Address', 'required|min_length[3]');
            $inserData = array(
                'name' => $this->input->post('payment_name'),
                'type' => $type,
                'wallet_address' => $this->input->post('wallet_address')
        );
        }else{
            $this->form_validation->set_rules('method_type', 'Payment Type', 'required|min_length[3]');
        }
        // Check if the form is valid
        if ($this->form_validation->run() == FALSE) {
            $errors = validation_errors();
            $this->session->set_flashdata('error', $errors);
            redirect('admin/payment-method-list');
        } else {
            $value = $this->input->post('lvalue');
            $name = $this->input->post('lname');
            $insert = $this->Payment_model->insert($inserData);
            if ($insert){
                $this->session->set_flashdata('success', 'Payment Method Added Successfully!');
                redirect('admin/payment-method-list');
            }else{
                $this->session->set_flashdata('error', 'Something went wrong. Please try again');
                redirect('admin/payment-method-list');
            }
        }
    }
    public function updateStatus(){
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $update = $this->Payment_model->update_status($id, $status);
        if ($update){
            $this->session->set_flashdata('success', 'Payment status updated Successfully!');
            redirect('admin/payment-method-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/payment-method-list');
        }
    }
    public function update(){
        $type = $this->input->post('method_type');
        $id = $this->input->post('pid');
        if($type == 'bank'){
            $this->form_validation->set_rules('bank_name', 'Bank Name', 'required|min_length[3]');
            $this->form_validation->set_rules('account_holder_name', 'Account Holder Name');
            $this->form_validation->set_rules('ifsc_code', 'Password', 'required');
            $this->form_validation->set_rules('account_no', 'Password', 'required');
            $inserData = array(
                'name' => $this->input->post('payment_name'),
                'type' => $type,
                'bank_name' => $this->input->post('bank_name'),
                'account_holder_name' => $this->input->post('account_holder_name'),
                'ifsc_code' => $this->input->post('ifsc_code'),
                'account_no' => $this->input->post('account_no')
        );
        }else if($type == 'crypto'){
            $this->form_validation->set_rules('wallet_address', 'Wallet Address', 'required|min_length[3]');
            $inserData = array(
                'name' => $this->input->post('payment_name'),
                'type' => $type,
                'wallet_address' => $this->input->post('wallet_address')
        );
        }else{
            $this->form_validation->set_rules('method_type', 'Payment Type', 'required|min_length[3]');
        }
        // Check if the form is valid
        if ($this->form_validation->run() == FALSE) {
            $errors = validation_errors();
            $this->session->set_flashdata('error', $errors);
            redirect('admin/payment-method-list');
        }else{
            $update = $this->Payment_model->update($id, $inserData);
            if ($update){
                $this->session->set_flashdata('success', 'Payment Method updated Successfully!');
                redirect('admin/payment-method-list');
            }else{
                $this->session->set_flashdata('error', 'Something went wrong. Please try again');
                redirect('admin/payment-method-list');
            }
        }
    }
    public function delete($id){
        $delete = $this->Payment_model->delete($id);
        if ($delete){
            $this->session->set_flashdata('success', 'Payment Method deleted Successfully!');
            redirect('admin/payment-method-list');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong. Please try again');
            redirect('admin/payment-method-list');
        }
    }
}