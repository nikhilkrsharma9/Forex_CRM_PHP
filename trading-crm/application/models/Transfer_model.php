<?php
class Transfer_model extends CI_Model {
    public function __construct() {
        $this->load->database();
    }
    public function get_list() {
        $query = $this->db->get('transfer_details');
        return $query->result_array();
    }
}