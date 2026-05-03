<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('add_mt5_user')) {
    function add_mt5_user($userData) {
        // Load CodeIgniter instance
        $CI =& get_instance();
        $userData['Manager_Index'] = $CI->config->item('mt_Manager_Index');
        // echo '<pre>'; print_r(json_encode($userData));die;

        // Get API URL from the config
        $api_url = $CI->config->item('mt5_api_url');
        $Manager_Index = $CI->config->item('mt_Manager_Index');
        $url = $api_url . "Adduser";

        // Initialize cURL
        $ch = curl_init($url);

        // Set cURL options for POST request
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($userData)); // Send data as JSON
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen(json_encode($userData))
        ));

        // Execute the request and get the response
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            $error_msg = 'Error:' . curl_error($ch);
            curl_close($ch);
            return array('status' => 'error', 'message' => $error_msg);
        }

        // Close cURL
        curl_close($ch);

        // Return the response
        return json_decode($response, true); // Return as an associative array
    }
}

if (!function_exists('get_user_list')) {
    function get_user_list() {
        $CI =& get_instance();
        $api_url = $CI->config->item('mt5_api_url');
        $Manager_Index = $CI->config->item('mt_Manager_Index');
        $url = $api_url . "GetUserList?Manager_Index=".$Manager_Index;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return 'Error:' . curl_error($ch);
        }

        curl_close($ch);

        return json_decode($response, true);
    }
}

if (!function_exists('get_group_list')) {
    function get_group_list() {
        $CI =& get_instance();
        $Manager_Index = $CI->config->item('mt_Manager_Index');
        $CI =& get_instance();
        $api_url = $CI->config->item('mt5_api_url');
        $url = $api_url . "GetGroups?Manager_Index=".$Manager_Index;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return 'Error:' . curl_error($ch);
        }

        curl_close($ch);

        return json_decode($response, true);
    }
}

if (!function_exists('make_deposit_balance')) {
    function make_deposit_balance($MT5Account, $deposit_amount) {
        $CI =& get_instance();
        $api_url = $CI->config->item('mt5_api_url');
        $Manager_Index = $CI->config->item('mt_Manager_Index');
        $url = $api_url . "MakeDepositBalance?Manager_Index=".$Manager_Index."&MT5Account=".$MT5Account."&Amount=".$deposit_amount."&Comment=TEST";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return 'Error:' . curl_error($ch);
        }

        curl_close($ch);

        return json_decode($response, true);
    }
}


if (!function_exists('get_user_info')) {
    function get_user_info($MT5Account) {
        $CI =& get_instance();
        $api_url = $CI->config->item('mt5_api_url');
        $Manager_Index = $CI->config->item('mt_Manager_Index');
        $url = $api_url . "GetUserInfo?Manager_Index=".$Manager_Index."&MT5Account=".$MT5Account;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return 'Error:' . curl_error($ch);
        }

        curl_close($ch);

        return json_decode($response, true);
    }
}

if (!function_exists('make_withdraw_balance')) {
    function make_withdraw_balance($MT5Account, $withdraw_amount) {
        $CI =& get_instance();
        $api_url = $CI->config->item('mt5_api_url');
        $Manager_Index = $CI->config->item('mt_Manager_Index');
        $url = $api_url . "MakeWithdrawBalance?Manager_Index=".$Manager_Index."&MT5Account=".$MT5Account."&Amount=".$withdraw_amount."&Comment=TEST";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return 'Error:' . curl_error($ch);
        }

        curl_close($ch);

        return json_decode($response, true);
    }
}

if (!function_exists('get_open_trade_by_account')) {
    function get_open_trade_by_account($MT5Account) {
        $CI =& get_instance();
        $api_url = $CI->config->item('mt5_api_url');
        $Manager_Index = $CI->config->item('mt_Manager_Index');
        $url = $api_url."GetOpenTradeByAccount?Manager_Index=".$Manager_Index."&MT5Accont=".$MT5Account;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return 'Error:' . curl_error($ch);
        }

        curl_close($ch);

        return json_decode($response, true);
    }
}

if (!function_exists('get_close_trade_by_account')) {
    function get_close_trade_by_account($MT5Account) {
        $CI =& get_instance();
        $api_url = $CI->config->item('mt5_api_url');
        $Manager_Index = $CI->config->item('mt_Manager_Index');
        $url = $api_url.'GetCloseTradeAll';
        $currentTime = new DateTime();
        $EndTime = $currentTime->format('Y-m-d H:i:s');

        $currentTime->modify('-1 minute');
        $StartTime = $currentTime->format('Y-m-d H:i:s');
        // echo $StartTime.'---'.$EndTime;die;

        // Define the query parameters
        $params = [
            'Manager_Index' => $Manager_Index,
            'MT5Accont' => $MT5Account,
            'StartTime' => $StartTime,
            'EndTime' => $EndTime
        ];

        // Build the query string with http_build_query to properly encode the parameters
        $query = http_build_query($params);

        // Combine the URL and query string
        $full_url = $url . '?' . $query;

        // Initialize cURL
        $ch = curl_init();

        // Set the URL and other options
        curl_setopt($ch, CURLOPT_URL, $full_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response instead of outputting it
        curl_setopt($ch, CURLOPT_HTTPGET, true); // Set the method to GET

        // Execute the cURL request
        $response = curl_exec($ch);

        // print_r($response);die;

        if (curl_errno($ch)) {
            return 'Error:' . curl_error($ch);
        }

        curl_close($ch);

        return json_decode($response, true);
    }
}

if (!function_exists('get_all_open_trade_by_account')) {
    function get_all_open_trade_by_account($MT5Account) {
        $CI =& get_instance();
        $api_url = $CI->config->item('mt5_api_url');
        $Manager_Index = $CI->config->item('mt_Manager_Index');
        $url = $api_url."GetOpenTradeByAccount?Manager_Index=".$Manager_Index."&MT5Accont=".$MT5Account;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $responseArray = json_decode($response, true);

        if (curl_errno($ch)) {
            return 'Error:' . curl_error($ch);
        }

        curl_close($ch);
        if (!isset($responseArray['Message'])){
            return $responseArray;
        }

        return json_decode($response, true);
    }
}

if (!function_exists('get_all_close_trade_by_account')) {
    function get_all_close_trade_by_account($MT5Account) {
        $CI =& get_instance();
        $api_url = $CI->config->item('mt5_api_url');
        $Manager_Index = $CI->config->item('mt_Manager_Index');
        $url = $api_url.'GetCloseTradeAll';
        $currentTime = new DateTime();
        $EndTime = $currentTime->format('Y-m-d H:i:s');

        $StartTime = '2024-10-10 00:00:00';
        // echo $StartTime.'---'.$EndTime;die;

        // Define the query parameters
        $params = [
            'Manager_Index' => $Manager_Index,
            'MT5Accont' => $MT5Account,
            'StartTime' => $StartTime,
            'EndTime' => $EndTime
        ];

        // Build the query string with http_build_query to properly encode the parameters
        $query = http_build_query($params);

        // Combine the URL and query string
        $full_url = $url . '?' . $query;

        // Initialize cURL
        $ch = curl_init();

        // Set the URL and other options
        curl_setopt($ch, CURLOPT_URL, $full_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response instead of outputting it
        curl_setopt($ch, CURLOPT_HTTPGET, true); // Set the method to GET

        // Execute the cURL request
        $response = curl_exec($ch);
        $responseArray = json_decode($response, true);

        if (curl_errno($ch)) {
            return 'Error:' . curl_error($ch);
        }

        curl_close($ch);
        if (!isset($responseArray['Message'])){
            return $responseArray;
        }

        // return json_decode($response, true);
    }
}