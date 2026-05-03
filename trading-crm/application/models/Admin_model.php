<?php
class Admin_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }
    public function get_user_by_email($email) {
        $this->db->where('email', $email);
        $query = $this->db->get('admin');
        return $query->row_array(); // Return single row
    }
    public function getClientCounts(){
        $this->db->select('
                COUNT(*) AS total_count, 
                SUM(CASE WHEN DATE(date) = CURDATE() THEN 1 ELSE 0 END) AS today_count
            ');
            $this->db->from('users');

            $query = $this->db->get();
            return $query->row();
    }
    public function getDepositSum(){
        $this->db->select('
                SUM(deposit_amount) AS total_deposit, COUNT(CASE WHEN status = "Pending" THEN 1 END) AS pending_count
            ');
            $this->db->from('deposit_details');

            $query = $this->db->get();
            return $query->row();
    }
    public function getWithdrawalSum(){
        $this->db->select('
                SUM(withdraw_amount) AS total_withdraw, 
                COUNT(CASE WHEN status = "Pending" THEN 1 END) AS pending_count
            ');
            $this->db->from('withdraw_details');

            $query = $this->db->get();
            return $query->row();
    }
    public function getTransactionCount(){
        $sql = "
            SELECT 
                SUM(today_count) AS total_today_count, 
                SUM(total_count) AS grand_total_count
            FROM (
                SELECT 
                    COUNT(CASE WHEN DATE(created_at) = CURDATE() THEN 1 END) AS today_count, 
                    COUNT(*) AS total_count
                FROM deposit_details

                UNION ALL

                SELECT 
                    COUNT(CASE WHEN DATE(date) = CURDATE() THEN 1 END) AS today_count, 
                    COUNT(*) AS total_count
                FROM transfer_details

                UNION ALL

                SELECT 
                    COUNT(CASE WHEN DATE(created_at) = CURDATE() THEN 1 END) AS today_count, 
                    COUNT(*) AS total_count
                FROM withdraw_details
            ) AS counts;
        ";

        // Execute the query
        $query = $this->db->query($sql);
        return $query->row();
    }
    public function get_client_list(){
        $query = $this->db->get('users');
        return $query->result_array();
    }
    public function get_client_by_user_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('users');
        return $query->row_array(); // Return single row
    }
    public function get_client_details_by_user_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('users');
        return $query->row_array(); // Return single row
    }
    public function get_client_bank_details_by_user_id($user_id) {
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('user_bank_details');
        if ($query->num_rows() > 0) {
            $result = $query->result_array();
        }else{
            $result = array('bank_name' => '','account_holder_name' => '','account_no' => '','ifsc_code' => '','swift_code' => '',);
        }
        return $result;
    }
    public function get_client_personal_details_by_user_id($user_id) {
        $this->db->where('id', $user_id);
        $users = $this->db->get('users');
        $user_details = $users->row_array();
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('user_personal_details');
        if ($query->num_rows() > 0) {
            $result = $query->row_array();
            $result['email'] = $user_details['email'];
            $result['name'] = $user_details['full_name'];
        }else{
            $result = array('name' => $user_details['full_name'], 'email' => $user_details['email'], 'dob' => '', 'contact_no' => '', 'education_level' => '');
        }
        // echo '<pre>';print_r($result);die;
        return $result;
    }
    public function get_user_by_id($id)
{
    return $this->db->get_where('admin', ['id' => $id])->row_array();
}

public function update_password($id, $hashed_password)
{
    $this->db->where('id', $id);
    return $this->db->update('admin', ['password' => $hashed_password]);
}


}
