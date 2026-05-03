<?php
class User_model extends CI_Model {

    private $user_id;
    public function __construct() {
        $this->load->database();
        $this->user_id = $this->session->userdata('user_id');
    }

    // Insert user into the database
    public function register_user($data) {
        return $this->db->insert('users', $data);
    }
    public function get_user_by_email($email) {
        $this->db->where('email', $email);
        $query = $this->db->get('users');
        return $query->row_array(); // Return single row
    }
    public function get_user_by_id($user_id) {
        $this->db->where('id', $user_id);
        $query = $this->db->get('users');
        return $query->row_array(); // Return single row
    }
    public function getLastMT5Account(){
        $this->db->select_max('MT5Account');
        $query = $this->db->get('account_details');
        // echo $query->row()->MT5Account;die;
        return $query->row()->MT5Account;
    }
    public function add_user($user){
        return $this->db->insert('account_details', $user);
    }
    public function get_user_details_by_mt5account($mt5account){
        $this->db->select('leaverage.name, groups.allias_name,account_details.Mt5Account,account_details.Master_Pwd,account_details.Investor_Pwd');
        $this->db->from('account_details');
        $this->db->join('leaverage', 'account_details.leaverage_id = leaverage.id');
        $this->db->join('groups', 'account_details.group_id = groups.id');

        // Add a WHERE condition to filter by minimum order amount
        $this->db->where('account_details.MT5Account = ', $mt5account);
        // $this->db->where('account_details.user_id = ', $this->user_id);

        $query = $this->db->get();
        // echo $this->db->last_query();die;
        return $query->row_array();
    }
    public function get_user_list(){
        $this->db->select('account_details.user_id,groups.allias_name,account_details.MT5Account');
        $this->db->from('account_details');
        $this->db->join('groups', 'account_details.group_id = groups.id');
        $this->db->order_by('groups.allias_name', 'ASC');
        $this->db->where('account_details.user_id', $this->user_id);
        $query = $this->db->get();
        // echo $this->db->last_query();die;
        $result = array();
        foreach ($query->result() as $row) {
            $result[$row->allias_name][] = $row->MT5Account;
        }
        return $result;
        // return $query->result_array();
    }
    public function get_user_details_list(){
        $this->db->where('user_id',$this->user_id);
        $this->db->where('isIbAccount',0);
        $this->db->where('isMasterIbAccount',0);
        $query = $this->db->get('account_details');
        return $query->result_array();
    }
    public function get_all_accoounts(){
        $query = $this->db->get('account_details');
        return $query->result_array();
    }
    public function add_deposit_data($deposit_details){
        return $this->db->insert('deposit_details', $deposit_details);
    }
    public function deposit_list(){
        $this->db->select('deposit_details.MT5Account,deposit_details.deposit_amount,deposit_details.payment_method_id,deposit_details.image,deposit_details.status,deposit_details.created_at,deposit_details.confirm_at,payment_methods.name');
        $this->db->from('deposit_details');
        $this->db->join('payment_methods', 'deposit_details.payment_method_id = payment_methods.id');
        $this->db->where('deposit_details.user_id', $this->user_id);
        $query = $this->db->get();
        return $query->result_array();
    }
    public function get_all_accounts_by_user_id(){
        $query = $this->db->get_where('account_details', array('user_id' => $this->user_id));
        return $query->result_array();
    }
    public function update_personal_details($user_id, $data){
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('user_personal_details');
        if($query->num_rows() > 0){
            $this->db->where('user_id', $user_id);
            return $this->db->update('user_personal_details',$data);
        }else{
            $data['user_id'] = $user_id;
            return $this->db->insert('user_personal_details',$data);
        }
    }
    public function get_personal_details_by_user_id($user_id){
        $query = $this->db->get_where('user_personal_details',array('user_id' => $user_id));
        return $query->row_array();
    }
    public function get_bank_details_by_user_id($user_id){
        $query = $this->db->get_where('user_bank_details',array('user_id' => $user_id));
        return $query->row_array();
    }
    public function update_bank_details($user_id, $data){
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('user_bank_details');
        if($query->num_rows() > 0){
            $this->db->where('user_id', $user_id);
            return $this->db->update('user_bank_details',$data);
        }else{
            $data['user_id'] = $user_id;
            return $this->db->insert('user_bank_details',$data);
        }
    }
    public function update_wallet_address($user_id, $data){
        $payment_method_id = $data['payment_method_id'];
        $this->db->where(array('user_id' => $user_id,'payment_method_id' => $payment_method_id));
        $query = $this->db->get('user_wallet_details');
        if($query->num_rows() > 0){
            $this->db->where(array('user_id' => $user_id,'payment_method_id' => $payment_method_id));
            return $this->db->update('user_wallet_details',$data);
        }else{
            $data['user_id'] = $user_id;
            return $this->db->insert('user_wallet_details',$data);
        }
    }
    public function get_user_payment_methods(){
        // $payment_methods_qry = $this->db->get('payment_methods');
        // $payment_methods = $payment_methods_qry->result_array();
        $this->db->select('pm.id,pm.type, pm.name, pm.type, ubd.bank_name, ubd.account_no, ubd.account_holder_name, ubd.ifsc_code, ubd.swift_code, uwd.wallet_address');
        $this->db->from('payment_methods pm');
        $this->db->join('user_bank_details ubd', 'pm.id = ubd.payment_method_id AND pm.type = "bank" AND ubd.user_id = '.$this->db->escape($this->user_id), 'left');
        $this->db->join('user_wallet_details uwd', 'pm.id = uwd.payment_method_id AND pm.type = "crypto" AND uwd.user_id = '.$this->db->escape($this->user_id), 'left');
        
        $query = $this->db->get();
        return $query->result_array();
        // echo '<pre>';print_r($query->result());die;
    }
    public function add_withdraw_data($withdraw_details){
        return $this->db->insert('withdraw_details', $withdraw_details);
    }
    public function withdraw_list(){
        $this->db->select('withdraw_details.MT5Account,withdraw_details.withdraw_amount,withdraw_details.payment_method_id,withdraw_details.status,withdraw_details.created_at,withdraw_details.approved_at,payment_methods.name');
        $this->db->from('withdraw_details');
        $this->db->join('payment_methods', 'withdraw_details.payment_method_id = payment_methods.id');
        $this->db->where('withdraw_details.user_id', $this->user_id);
        $query = $this->db->get();
        return $query->result_array();
    }
    public function add_transfer_data($transfer_details){
        return $this->db->insert('transfer_details', $transfer_details);
    }
    public function transfer_list(){
        $this->db->where('user_id', $this->user_id);
        $query = $this->db->get('transfer_details');
        return $query->result_array();
    }
    public function get_total_deposit(){
        $this->db->select_sum('deposit_amount');
        $this->db->where('user_id', $this->user_id);
        $query = $this->db->get('deposit_details');
        $result = $query->row();
        $total_sum = $result->deposit_amount;
        return $total_sum;
    }
    public function get_total_withdraw(){
        $this->db->select_sum('withdraw_amount');
        $this->db->where('user_id', $this->user_id);
        $query = $this->db->get('withdraw_details');
        $result = $query->row();
        $total_sum = $result->withdraw_amount;
        return $total_sum;
    }
    public function get_is_email_verified($email){
        $query = $this->db->get_where('users',array('email' => $email));
        $result = $query->row_array();
        return $result['isVerified'];
    }
    public function get_user_by_token($token){
        $query = $this->db->get_where('users',array('activation_token' => $token));
        $result = $query->row_array();
        return $result;
    }
    public function get_userid_by_account($MT5Account){
        $query = $this->db->get_where('account_details',array('MT5Account' => $MT5Account));
        if($query->num_rows() > 0){
            $result = $query->row_array()['user_id'];
            return $result;
        }
        return '';
    }
}
