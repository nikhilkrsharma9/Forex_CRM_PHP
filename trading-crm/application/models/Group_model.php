<?php
class Group_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }
    public function get_list() {
        $query = $this->db->get('groups');
        return $query->result_array();
    }
    public function get_active_list() {
        $query = $this->db->get_where('groups',array('status' => 'Active'));
        return $query->result_array();
    }
    public function insert($data){
        return $this->db->insert('groups', $data);
    }
    public function update_status($id, $status){
        $this->db->where('id', $id);
        return $this->db->update('groups',array('status'=>$status));
    }
    public function update_referral_status($id, $status){
        $this->db->where('id', $id);
        return $this->db->update('groups',array('is_referral'=>$status));
    }
    public function update($id, $data){
        $this->db->where('id', $id);
        return $this->db->update('groups',$data);
    }
    public function delete($id){
        $this->db->where('id', $id);
        return $this->db->delete('groups');
    }
    public function get_group_name_by_id($id){
        $query = $this->db->get_where('groups',array('id' => $id));
        return $query->row()->group_name;
    }
    public function is_allias_exist($group_name,$allias_name){
        $group_name = addslashes($group_name);
        $query = $this->db->get_where('groups',array('group_name' => $group_name, 'allias_name' => $allias_name));
        return $query->row();
    }
}