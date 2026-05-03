<?php
class Payment_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }
    public function get_list() {
        $query = $this->db->get('payment_methods');
        return $query->result_array();
    }
    public function get_active_list() {
        $query = $this->db->get_where('payment_methods', array('status' => 'Active'));
        return $query->result_array();
    }
    public function insert($data){
        return $this->db->insert('payment_methods', $data);
    }
    public function update_status($id, $status){
        $this->db->where('id', $id);
        return $this->db->update('payment_methods',array('status'=>$status));
    }
    public function update($id, $data){
        $this->db->where('id', $id);
        return $this->db->update('payment_methods',$data);
    }
    public function delete($id){
        $this->db->where('id', $id);
        return $this->db->delete('payment_methods');
    }
    public function get_crypto_payment_methods_by_user_id($user_id){
        $this->db->select('pm.name AS payment_method_name,pm.id AS payment_method_id, IFNULL(uwd.wallet_address, "") AS wallet_address');
        $this->db->from('payment_methods pm');
        $this->db->join('user_wallet_details uwd', 'pm.id = uwd.payment_method_id AND uwd.user_id = ' . (int)$user_id, 'left');
        $this->db->where('pm.type', 'crypto');
        
        $query = $this->db->get();
        return $query->result_array();
    }
}