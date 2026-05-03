<?php
class IBUser_model extends CI_Model {

    private $user_id;
    public function __construct() {
        $this->load->database();
        $this->user_id = $this->session->userdata('user_id');
    }
    public function get_ib_account_by_user_id($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('isIbAccount', 1);
        $query = $this->db->get('account_details');
        return $query->row_array();
    }
    public function get_master_ib_account_by_user_id($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('isMasterIbAccount', 1);
        $query = $this->db->get('account_details');
        return $query->row_array();
    }
    public function get_ib_user_id_by_account($MT5Account) {
        $this->db->where('MT5Account', $MT5Account);
        $this->db->where('isIbAccount', 1);
        $query = $this->db->get('account_details');
        return $query->row_array();
    }
    public function isMT5AccountIB($MT5Account){
        $query = $this->db->query("SELECT *,
       CASE
           WHEN isIbAccount = 0 AND isMasterIbAccount = 0 THEN 0
           WHEN isIbAccount = 1 AND isMasterIbAccount = 0 THEN 1
           WHEN isIbAccount = 0 AND isMasterIbAccount = 1 THEN 2
           ELSE NULL
       END AS accountType
        FROM account_details where MT5Account='$MT5Account'");
        $result = $query->row_array();
        return $result;
        // echo'<pre>';print_r($result);die;
    }
}
