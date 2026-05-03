<?php
class Withdraw_model extends CI_Model {
    public function __construct() {
        $this->load->database();
    }
    public function get_list() {
        $this->db->select('withdraw_details.*,payment_methods.name,payment_methods.type,account_details.fname,account_details.lname');
        $this->db->from('withdraw_details');
        $this->db->join('payment_methods', 'withdraw_details.payment_method_id = payment_methods.id','left');
        $this->db->join('account_details', 'account_details.MT5Account = withdraw_details.MT5Account','left');
        $query = $this->db->get();
        $withdraw_details = $query->result_array();
        $result = [];
        foreach ($withdraw_details as $key => $value) {
            $result[] = $value;
            $payment_type = $value['type'];
            if ($payment_type == 'bank') {
                $user_bank_details = $this->db->get_where('user_bank_details', array('user_id' => $value['user_id']))->row_array();
                if ($user_bank_details){
                    $result[$key]['bank_name'] = $user_bank_details['bank_name'];
                    $result[$key]['account_holder_name'] = $user_bank_details['account_holder_name'];
                    $result[$key]['account_no'] = $user_bank_details['account_no'];
                    $result[$key]['ifsc_code'] = $user_bank_details['ifsc_code'];
                    $result[$key]['swift_code'] = $user_bank_details['swift_code'];
                }else{
                    $result[$key]['bank_name'] = '';
                    $result[$key]['account_holder_name'] = '';
                    $result[$key]['account_no'] = '';
                    $result[$key]['ifsc_code'] = '';
                    $result[$key]['swift_code'] = '';
                }
            }else{
                $user_wallet_details = $this->db->get_where('user_wallet_details', array('user_id' => $value['user_id']))->row_array();
                if ($user_wallet_details){
                    $result[$key]['wallet_address'] = $user_wallet_details['wallet_address'];
                }else{
                    $result[$key]['wallet_address'] = '';
                }
            }
        }
        // echo $this->db->last_query();die;
        // echo '<pre>';print_r($result);die;
        return $result;
    }
    public function get_withdraw_details_by_id($id){
        $query = $this->db->get_where('withdraw_details',array('id'=>$id));
        return $query->row_array();
    }
    public function update_status($id, $status){
        $this->db->where('id', $id);
        return $this->db->update('withdraw_details',array('status'=>$status));
    }
    public function get_pending_list() {
        $this->db->select('withdraw_details.*,payment_methods.name,payment_methods.type,account_details.fname,account_details.lname');
        $this->db->from('withdraw_details');
        $this->db->join('payment_methods', 'withdraw_details.payment_method_id = payment_methods.id','left');
        $this->db->join('account_details', 'account_details.MT5Account = withdraw_details.MT5Account','left');
        $this->db->where('withdraw_details.status','Pending');
        $query = $this->db->get();
        $withdraw_details = $query->result_array();
        $result = [];
        foreach ($withdraw_details as $key => $value) {
            $result[] = $value;
            $payment_type = $value['type'];
            if ($payment_type == 'bank') {
                $user_bank_details = $this->db->get_where('user_bank_details', array('user_id' => $value['user_id']))->row_array();
                if ($user_bank_details){
                    $result[$key]['bank_name'] = $user_bank_details['bank_name'];
                    $result[$key]['account_holder_name'] = $user_bank_details['account_holder_name'];
                    $result[$key]['account_no'] = $user_bank_details['account_no'];
                    $result[$key]['ifsc_code'] = $user_bank_details['ifsc_code'];
                    $result[$key]['swift_code'] = $user_bank_details['swift_code'];
                }else{
                    $result[$key]['bank_name'] = '';
                    $result[$key]['account_holder_name'] = '';
                    $result[$key]['account_no'] = '';
                    $result[$key]['ifsc_code'] = '';
                    $result[$key]['swift_code'] = '';
                }
            }else{
                $user_wallet_details = $this->db->get_where('user_wallet_details', array('user_id' => $value['user_id']))->row_array();
                if ($user_wallet_details){
                    $result[$key]['wallet_address'] = $user_wallet_details['wallet_address'];
                }else{
                    $result[$key]['wallet_address'] = '';
                }
            }
        }
        // echo $this->db->last_query();die;
        // echo '<pre>';print_r($result);die;
        return $result;
    }
}