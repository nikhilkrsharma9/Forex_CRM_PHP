<?php
class Leaverage_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }
    public function get_list() {
        $query = $this->db->get('leaverage');
        return $query->result_array();
    }
    public function get_active_list() {
        $query = $this->db->get_where('leaverage', array('status' => 'Active'));
        return $query->result_array();
    }
    public function insert($data){
        return $this->db->insert('leaverage', $data);
    }
    public function update_status($id, $status){
        $this->db->where('id', $id);
        return $this->db->update('leaverage',array('status'=>$status));
    }
    public function update($id, $data){
        $this->db->where('id', $id);
        return $this->db->update('leaverage',$data);
    }
    public function delete($id){
        $this->db->where('id', $id);
        return $this->db->delete('leaverage');
    }
    public function get_leaverage_name_by_id($id){
        $query = $this->db->get_where('leaverage',array('id' => $id));
        // echo $this->db->last_query();die;
        return $query->row()->name;
    }
}