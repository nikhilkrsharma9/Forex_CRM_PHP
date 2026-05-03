<?php
class Deposit_model extends CI_Model {
    public function __construct() {
        $this->load->database();
    }
    public function get_list() {
        $this->db->select('deposit_details.*,payment_methods.name,account_details.fname,account_details.lname');
        $this->db->from('deposit_details');
        $this->db->join('payment_methods', 'deposit_details.payment_method_id = payment_methods.id','left');
        $this->db->join('account_details', 'account_details.MT5Account = deposit_details.MT5Account','left');
        $query = $this->db->get();
        // echo $this->db->last_query();die;
        // echo'<pre>';print_r($query->result_array());die;
        return $query->result_array();
    }
    public function get_deposit_details_by_id($id){
        $query = $this->db->get_where('deposit_details',array('id'=>$id));
        return $query->row_array();
    }
    public function update_status($id, $status){
        $this->db->where('id', $id);
        return $this->db->update('deposit_details',array('status'=>$status));
    }
    public function delete($id){
        $this->db->where('id', $id);
        return $this->db->delete('deposit_details');
    }
    public function get_pending_list() {
        $this->db->select('deposit_details.*,payment_methods.name,account_details.fname,account_details.lname');
        $this->db->from('deposit_details');
        $this->db->join('payment_methods', 'deposit_details.payment_method_id = payment_methods.id','left');
        $this->db->join('account_details', 'account_details.id = deposit_details.user_id','left');
        $this->db->where('deposit_details.status','Pending');
        $query = $this->db->get();
        // echo $this->db->last_query();die;
        return $query->result_array();
    }
}