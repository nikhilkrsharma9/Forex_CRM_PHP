<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransferController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('Transfer_model');
		// Check if the user is logged in (i.e., if 'user_id' session is set)
		if (!$this->session->userdata('admin_id')) {
			// Redirect to login page if user is not logged in
			redirect('admin/login');
		}
    }
    
    public function index() {
        $transfer_list =  $this->Transfer_model->get_list();
        $data['page_title'] = 'Transfer List || Trading CRM || Vibes Melody';
        $data['transfer_list'] = $transfer_list;
        // echo '<pre>'; print_r($data);die;
        $this->load->view('admin/transfer/list', $data);
    }
}