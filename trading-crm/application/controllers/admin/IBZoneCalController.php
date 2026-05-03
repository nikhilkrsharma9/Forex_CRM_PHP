<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class IBZoneCalController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Group_model');
        $this->load->model('IBZone_model');
        $this->load->helper('mt5_helper');
		// Check if the user is logged in (i.e., if 'user_id' session is set)
		// if (!$this->session->userdata('admin_id')) {
		// 	// Redirect to login page if user is not logged in
		// 	redirect('admin/login');
		// }
    }

    //IB calculation parts

    public function calculateLevelCommission(){
        $trades = $this->IBZone_model->get_latest_trades();
        // echo '<pre>';print_r($trades);die;
        foreach($trades as $trade){
            $trade_id = $trade['id'];
            $user_id = $trade['user_id'];
            $MT5Account = $trade['MT5Account'];
            $Lot = $trade['Lot'];
            // echo $trade_id.'--'.$MT5Account.'--'.$Lot.'<br>';
            $levelMembers = $this->IBZone_model->getUpperTenLevelMembers($user_id);
            foreach($levelMembers as $level => $levelMemberUserId){
                $levelCommissionPerLot = $this->IBZone_model->get_level_per_commission($level, $user_id);
                $commission = ($levelCommissionPerLot) * $Lot;
                // echo $level.'--'.$MT5Account.'--'.$levelMemberUserId.'--'.$levelCommissionPerLot.'--'.$commission.'<br />';
                $insertData = array(
                    'user_id' => $levelMemberUserId,
                    'trade_id' => $trade_id,
                    'levelMemberUserId' => $user_id,
                    'levelMemberMT5Account' => $MT5Account,
                    'level' => $level,
                    'commission' => $commission,
                    'lot' => $Lot,
                );
                // echo '<pre>';print_r($insertData);
                $this->IBZone_model->insert_commision($insertData);
            }
        }
    }
    public function getNewOpenTrade(){
        $user_list = $this->User_model->get_all_accoounts();
        $merged_array = [];
        foreach ($user_list as $key => $value) {
            $MT5Account = $value['MT5Account'];
            $response = get_open_trade_by_account($MT5Account);
            // echo $MT5Account.'<br>';
            echo '<pre>';print_r($response);
        }
    }
    public function getNewCloseTrade(){
        $user_list = $this->User_model->get_all_accoounts();
        $closeTrades = [];
        foreach ($user_list as $key => $value) {
            $MT5Account = $value['MT5Account'];
            $response = get_close_trade_by_account($MT5Account);    
            if (!empty($response)) {
                // Merge the non-empty array into the closeTrades
                $closeTrades = array_merge($closeTrades, $response);
            }
        }
        //echo '<pre>';print_r($closeTrades);
        foreach ($closeTrades as $closeTrade) {
            $MT5Account = $closeTrade['MT5Account'];
            $user_id = $this->User_model->get_userid_by_account($MT5Account);
            $insertData = array(
                'user_id' => $user_id,
                'MT5Account' => $closeTrade['MT5Account'],
                'Close_Price' => $closeTrade['Close_Price'],
                'Close_Time1' => $closeTrade['Close_Time1'],
                'Close_Time' => $closeTrade['Close_Time'],
                'Comment' => $closeTrade['Comment'],
                'Commission' => $closeTrade['Commission'],
                'OrderType' => $closeTrade['OrderType'],
                'Lot' => $closeTrade['Lot'],
                'ContractSize' => $closeTrade['ContractSize'],
                'Open_Price' => $closeTrade['Open_Price'],
                'Open_Time1' => $closeTrade['Open_Time1'],
                'Open_Time' => $closeTrade['Open_Time'],
                'Open_Time_Sec' => $closeTrade['Open_Time_Sec'],
                'PositionId' => $closeTrade['PositionId'],
                'Profit' => $closeTrade['Profit'],
                'Stop_Loss' => $closeTrade['Stop_Loss'],
                'Swap' => $closeTrade['Swap'],
                'Symbol' => $closeTrade['Symbol'],
                'Target_Price' => $closeTrade['Target_Price'],
                'Taxes' => $closeTrade['Taxes'],
                'Ticket' => $closeTrade['Ticket'],
                'Timestamp' => $closeTrade['Timestamp'],
                'oBSFlag' => $closeTrade['oBSFlag'],
                'uPosStatus' => $closeTrade['uPosStatus'],
                'uTradeFlag' => $closeTrade['uTradeFlag']
            );
            // echo '<pre>';print_r($insertData);
            $this->IBZone_model->add_new_close_trade($insertData);
        }
    }
    //Master IB calculation parts
    public function getMasterUpperTenLevelMembers($user_id){
        $levelMembers = [];
        for($level = 1; $level <= 10 ; $level++){
            $referral_id = $this->IBZone_model->get_master_referral_id($user_id);
            if($referral_id != ''){
                $levelMembers[$level] = $referral_id;
                $user_id = $referral_id;
            }
        }
        // echo '<pre>';print_r($levelMembers);die;
        return $levelMembers;
    }
    public function calculateMasterLevelCommission(){
        $trades = $this->IBZone_model->get_latest_master_trades();
        // echo '<pre>';print_r($trades);die;
        foreach($trades as $trade){
            $trade_id = $trade['id'];
            $user_id = $trade['user_id'];
            $MT5Account = $trade['MT5Account'];
            $Lot = $trade['Lot'];
            $levelMembers = $this->getMasterUpperTenLevelMembers($user_id);
            $master_user = end($levelMembers);
            // echo $trade_id.'--'.$MT5Account.'--'.$Lot.'--'.$user_id.'--'.$master_user.'<br>';
            foreach($levelMembers as $level => $levelMemberUserId){
                $levelCommissionPerLot = $this->IBZone_model->get_master_level_per_commission($level, $MT5Account,$master_user);
                $masterCommissionPerLot = $this->IBZone_model->get_total_master_distribution($MT5Account,$master_user);
                $perLotCommission = 0;
                if ((int)$levelMemberUserId == (int)$master_user){
                    $perLotCommission = $masterCommissionPerLot;
                }else{
                    $perLotCommission = $levelCommissionPerLot;
                }
                $commission = ($perLotCommission) * $Lot;
                // echo $level.'--'.$MT5Account.'--'.$levelMemberUserId.'--'.$masterCommissionPerLot.'--'.$commission.'<br />';
                $insertData = array(
                    'user_id' => $levelMemberUserId,
                    'trade_id' => $trade_id,
                    'levelMemberUserId' => $user_id,
                    'levelMemberMT5Account' => $MT5Account,
                    'level' => $level,
                    'commission' => $commission,
                    'lot' => $Lot,
                );
                // echo '<pre>';print_r($insertData);
                if($commission > 0){
                    $this->IBZone_model->insert_master_commision($insertData);
                }
            }
        }
    }    
}