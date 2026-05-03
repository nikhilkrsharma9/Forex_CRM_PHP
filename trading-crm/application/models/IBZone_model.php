<?php
class IBZone_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }
    public function get_level_commssion_data() {
        $query = $this->db->get('groups');
        $groups = $query->result_array();
        $commission_list = [];
        foreach ($groups as $group) {
            $group_id = $group['id'];
            // $group_allias_name = $group['allias_name'];
            $group_allias_name = str_replace(' ', '', $group['allias_name']);
            for($level = 1 ; $level <= 10 ; $level++) {
                $lcommision = $this->get_commission_details_by_level_group_id($level, $group_id);
                if($lcommision){
                    $commission_list[$group_allias_name][$level-1] = $lcommision;
                }else{
                    $commission_list[$group_allias_name][$level-1]['id'] = 0;
                    $commission_list[$group_allias_name][$level-1]['group_id'] = $group_id;
                    $commission_list[$group_allias_name][$level-1]['level'] = $level;
                    $commission_list[$group_allias_name][$level-1]['commission'] = 0;
                    $commission_list[$group_allias_name][$level-1]['deposit_commission'] = 0;
                }
            }
        }
        // echo '<pre>';print_r($commission_list);die;
        return $commission_list;
    }
    public function get_commission_details_by_level_group_id($level, $group_id){
        $query = $this->db->get_where('level_income_commission',array('group_id'=>$group_id,'level'=>$level));
        return $query->row_array();
    }
    public function add_commision($data){
        return $this->db->insert('level_income_commission',$data);
    }
    public function update_commision($id, $commission,$deposit_commission){
        $this->db->where('id', $id);
        return $this->db->update('level_income_commission', array('commission'=>$commission,'deposit_commission' => $deposit_commission));
    }    
    public function getUpperTenLevelMembers($user_id){
        $levelMembers = [];
        for($level = 1; $level <= 10 ; $level++){
            $referral_id = $this->IBZone_model->get_referral_id($user_id);
            if($referral_id != ''){
                $levelMembers[$level] = $referral_id;
                $user_id = $referral_id;
            }
        }
        // echo '<pre>';print_r($levelMembers);die;
        return $levelMembers;
    }
    public function get_referral_id($user_id){
        $query = $this->db->get_where('users',array('id'=>$user_id));
        return $query->row_array()['referral_id'];
    }
    public function get_level_per_commission($level, $user_id){
        $this->db->select('level_income_commission.commission');
        $this->db->from('level_income_commission');
        $this->db->join('account_details', 'account_details.group_id = level_income_commission.group_id');
        $this->db->where('level_income_commission.level', $level);
        $this->db->where('account_details.user_id', $user_id);
        $query = $this->db->get();
        if($query->num_rows() > 0) {
            $commission = $query->row_array()['commission'];
        }else{
            $commission = 0;
        }
        return $commission;
        // echo $commission;die;

    }
    public function add_new_close_trade($data){
        $PositionId = $data['PositionId'];
        $query = $this->db->get_where('user_trade_details', array('PositionId' => $PositionId));
        if($query->num_rows() == 0){
            $this->db->insert('user_trade_details', $data);
        }
    }
    public function get_latest_trades(){
        $query = $this->db->get_where('user_trade_details', array('commissionStatus' => 0));
        return $query->result_array();
    }
    public function insert_commision($data){
        $trade_id = $data['trade_id'];
        $user_id = $data['user_id'];
        $query = $this->db->get_where('user_ibcommission', array('trade_id' => $trade_id,'user_id' => $user_id));
        if($query->num_rows() == 0){
            $insert = $this->db->insert('user_ibcommission', $data);
            if($insert){
                $this->db->where('id', $trade_id);
                $this->db->update('user_trade_details', array('commissionStatus' => 1));
            }
        }
    }
    public function get_commision_details_by_userid($user_id){
        $query = $this->db->get_where('user_ibcommission',array('user_id' => $user_id));
        return $query->result_array();
    }
    public function get_master_level_commssion_data() {
        $query = $this->db->get('groups');
        $groups = $query->result_array();
        $commission_list = [];
        foreach ($groups as $group) {
            $group_id = $group['id'];
            // $group_allias_name = $group['allias_name'];
            $group_allias_name = str_replace(' ', '', $group['allias_name']);
            $lcommision = $this->get_master_commission_details_by_group_id($group_id);
            if($lcommision){
                $commission_list[$group_allias_name] = $lcommision;
                $commission_list[$group_allias_name]['allias_name'] = $group['allias_name'];
            }else{
                $commission_list[$group_allias_name]['id'] = 0;
                $commission_list[$group_allias_name]['group_id'] = $group_id;
                $commission_list[$group_allias_name]['commission'] = 0;
                $commission_list[$group_allias_name]['allias_name'] = $group['allias_name'];
            }
        }
        // echo '<pre>';print_r($commission_list);die;
        return $commission_list;
    }
    public function get_master_commission_details_by_group_id($group_id){
        $query = $this->db->get_where('master_income_commission',array('group_id'=>$group_id));
        return $query->row_array();
    }
    public function add_master_commision($data){
        return $this->db->insert('master_income_commission',$data);
    }
    public function update_master_commision($id, $commission){
        $this->db->where('id', $id);
        return $this->db->update('master_income_commission', array('commission'=>$commission));
    }
    public function get_master_level_commssion_data_by_user($user_id) {
        $query = $this->db->get('groups');
        $groups = $query->result_array();
        $commission_list = [];
        foreach ($groups as $group) {
            $group_id = $group['id'];
            // $group_allias_name = $group['allias_name'];
            $group_allias_name = str_replace(' ', '', $group['allias_name']);
            for($level = 1 ; $level < 10 ; $level++) {
                $lcommision = $this->get_commission_details_by_level_group_id_and_user($level, $group_id,$user_id);
                if($lcommision){
                    $commission_list[$group_allias_name][$level-1] = $lcommision;
                }else{
                    $max_commmission = $this->get_master_income_commission_by_group_id($group_id);
                    $commission_list[$group_allias_name][$level-1]['id'] = 0;
                    $commission_list[$group_allias_name][$level-1]['group_id'] = $group_id;
                    $commission_list[$group_allias_name][$level-1]['level'] = $level;
                    $commission_list[$group_allias_name][$level-1]['commission'] = 0;
                    $commission_list[$group_allias_name][$level-1]['max_commission'] = $max_commmission;
                }
            }
        }
        // echo '<pre>';print_r($commission_list);die;
        return $commission_list;
    }
    public function get_commission_details_by_level_group_id_and_user($level, $group_id,$user_id){
        $this->db->select('master_level_income_commission.*, master_income_commission.commission as max_commission');
        $this->db->from('master_level_income_commission');
        $this->db->join('master_income_commission', 'master_income_commission.group_id = master_level_income_commission.group_id', 'left');
        // $query = $this->db->get_where('master_level_income_commission',array('group_id'=>$group_id,'level'=>$level,'user_id'=>$user_id));
        $this->db->where('master_level_income_commission.group_id',$group_id);
        $this->db->where('master_level_income_commission.level',$level);
        $this->db->where('master_level_income_commission.user_id',$user_id);
        $query = $this->db->get();
        return $query->row_array();
    }
    public function add_user_master_commision($data){
        return $this->db->insert('master_level_income_commission',$data);
    }
    public function update_user_master_commision($id, $commission,$user_id){
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('master_level_income_commission', array('commission'=>$commission));
    }
    public function get_group_master_max_commission(){
        $this->db->select('groups.*, master_income_commission.commission');
        $this->db->from('groups');
        $this->db->join('master_income_commission', 'master_income_commission.group_id = groups.id', 'left');
        $query = $this->db->get();
        return $query->result_array();
    }
    public function get_master_income_commission_by_group_id($group_id){
        $query = $this->db->get_where('master_income_commission',array('group_id'=>$group_id));
        return $query->row_array()['commission'];
    }
    public function get_master_referral_id($user_id){
        $query = $this->db->get_where('users',array('id'=>$user_id));
        return $query->row_array()['master_referral_id'];
    }
    public function get_latest_master_trades(){
        $query = $this->db->get_where('user_trade_details', array('masterCommissionStatus' => 0));
        return $query->result_array();
    }
    public function get_master_level_per_commission($level, $MT5Account,$master_user){
        $group_id = $this->get_group_id_by_user($MT5Account);
        // echo $level.'--'.$MT5Account.'--'.$master_user.'--'.$group_id.'<br>';
        $query = $this->db->get_where('master_level_income_commission', array('user_id' => $master_user,'level' => $level,'group_id' => $group_id));
        if($query->num_rows() > 0) {
            $commission = $query->row_array()['commission'];
        }else{
            $commission = 0;
        }
        return $commission;
        // echo $commission;die;

    }
    function get_group_id_by_user($MT5Account){
        $query = $this->db->get_where('account_details',array('MT5Account'=>$MT5Account));
        return $query->row_array()['group_id'];
    }
    public function get_total_master_distribution($MT5Account,$master_user){
        $group_id = $this->get_group_id_by_user($MT5Account);
        $max_commission = $this->get_master_income_commission_by_group_id($group_id);
        $this->db->select_sum('commission');
        $this->db->where('user_id', $master_user);
        $this->db->where('group_id', $group_id);
        $query = $this->db->get('master_level_income_commission');
        $result = $query->row();
        $commission = $result->commission;
        $master_commission = $max_commission - $commission;
        return $master_commission;
        // echo '<pre>';print_r($master_commission);die;
    }
    public function insert_master_commision($data){
        $trade_id = $data['trade_id'];
        $user_id = $data['user_id'];
        $query = $this->db->get_where('user_master_ibcommission', array('trade_id' => $trade_id,'user_id' => $user_id));
        if($query->num_rows() == 0){
            $insert = $this->db->insert('user_master_ibcommission', $data);
            if($insert){
                $this->db->where('id', $trade_id);
                $this->db->update('user_trade_details', array('masterCommissionStatus' => 1));
            }
        }
    }
    public function get_master_commision_details_by_userid($user_id){
        $query = $this->db->get_where('user_master_ibcommission',array('user_id' => $user_id));
        return $query->result_array();
    }
    public function get_level_per_deposit_commission($level, $user_id){
        $this->db->select('level_income_commission.deposit_commission');
        $this->db->from('level_income_commission');
        $this->db->join('account_details', 'account_details.group_id = level_income_commission.group_id');
        $this->db->where('level_income_commission.level', $level);
        $this->db->where('account_details.user_id', $user_id);
        $query = $this->db->get();
        if($query->num_rows() > 0) {
            $commission = $query->row_array()['deposit_commission'];
        }else{
            $commission = 0;
        }
        return $commission;
        // echo $commission;die;

    }
    public function insert_deposit_commision($data){
        $deposit_id = $data['deposit_id'];
        $user_id = $data['user_id'];
        $query = $this->db->get_where('user_ib_deposit_commission', array('deposit_id' => $deposit_id,'user_id' => $user_id));
        if($query->num_rows() == 0){
            $insert = $this->db->insert('user_ib_deposit_commission', $data);
        }
    }
}
