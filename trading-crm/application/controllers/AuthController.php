<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AuthController extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('IBUser_model');
        $this->load->library('phpmailer_lib');
        // $this->load->library('curl');
    }
    private $merchantId = 'PGTESTPAYUAT';
    private $apiKey = 'your-api-key';
    private $apiUrl = 'https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/pay'; // Use sandbox/test URL for testing

    public function createOrder() {
        // Load the necessary libraries
        $this->load->library('curl'); // If you're using cURL helper
        $this->load->helper('url');

        // Order details
        $orderId = uniqid(); // Generate a unique order ID
        // $amount = $this->input->post('amount'); // Amount in paise (e.g., Rs 100 = 10000 paise)
        // $callbackUrl = base_url('PaymentController/paymentCallback'); // Your callback URL

        $data = [
            // "merchantId" => $this->merchantId,
            // "orderId" => 'MT7850590068188104',
            // "amount" => $amount,
            // "currency" => "INR",
            // "callbackUrl" => $callbackUrl,
            
            "merchantId" => "PGTESTPAYUAT",
            "merchantTransactionId" => "MT7850590068188104",
            "merchantUserId" => "MUID123",
            "amount" => 10000,
            "redirectUrl" => "https://webhook.site/redirect-url",
            "redirectMode" => "REDIRECT",
            "callbackUrl" => "https://webhook.site/callback-url",
            "mobileNumber" => "9999999999",
        ];

        // Create authorization header
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey,
        ];

        // Send the request
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode == 200) {
            $responseData = json_decode($response, true);
            $paymentUrl = $responseData['data']['paymentUrl']; // PhonePe's payment page URL
            redirect($paymentUrl); // Redirect the user to PhonePe for payment
        } else {
            // Handle errors
            echo "Error creating order: " . $response;
        }
    }
	public function index(){
        $data['page_title'] = 'Login || Trading CRM || Vibes Melody';
		$this->load->view('front/auth/login',$data);
	}
	public function register(){
        $data['page_title'] = 'Register || Trading CRM || Vibes Melody';
        $data['referral_id'] = '';
        $data['accountType'] = 0;
		$this->load->view('front/auth/register',$data);
	}
	public function registerWithReferral($id){
        $IbAccount = $this->IBUser_model->isMT5AccountIB($id);
        if($IbAccount){
            if($IbAccount['accountType'] == 0){
                $this->session->set_flashdata('error', 'This is not a valid IB referral.');
                redirect('register');
            }else{
                $data['page_title'] = 'Register || Trading CRM || Vibes Melody';
                $data['referral_id'] = $id;
                $data['accountType'] = $IbAccount['accountType'];
                $this->load->view('front/auth/register',$data);
            }
        }else{
            $this->session->set_flashdata('error', 'This is not a valid IB referral.');
            redirect('register');
        }
	}
	public function doRegister() {
        // Define validation rules
        $this->form_validation->set_rules('full_name', 'Full Name', 'required|min_length[3]|max_length[50]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|matches[password]');
        // $this->form_validation->set_rules('terms', 'Terms', 'required', array('required' => 'You must agree to the terms and conditions.'));
        $email = $this->input->post('email');
        $username = $this->input->post('full_name');
        $password = $this->input->post('password');
        $referral_mt5_id = $this->input->post('referral_id');
        if($referral_mt5_id == ''){
            $redirect_url = 'register';
        }else{
            $redirect_url = 'register/'.$referral_mt5_id;
        }
        $referral_user_details = $this->IBUser_model->isMT5AccountIB($referral_mt5_id);
        $referral_id = $referral_user_details['user_id'];
        $accountType = $referral_user_details['accountType'];
        // echo '<pre>';print_r($referral_user_details);die;
        $user = $this->User_model->get_user_by_email($this->input->post('email'));

        if ($user ) {
            $this->session->set_flashdata('error', 'This email address is already in use.');
            redirect($redirect_url);
        }
        if ($this->form_validation->run() == FALSE) {
            // Validation failed, reload the form with errors
            $this->session->set_flashdata('error', validation_errors());
            redirect($redirect_url);
        } else {
            // Hash the password
            $hashedPassword = password_hash($this->input->post('password'), PASSWORD_DEFAULT);    // Generate a token and set expiry time (1 hour)
            $token = bin2hex(random_bytes(50));
            $expiry_time = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Prepare the data for insertion
            $userData = array(
                'full_name' => $this->input->post('full_name'),
                'email' => $this->input->post('email'),
                'password' => $hashedPassword,        
                'activation_token' => $token,
                'token_expiry' => $expiry_time,
            );
            if($accountType == 1){
                $userData['referral_id'] = $referral_id;
            }else if($accountType == 2){
                $userData['master_referral_id'] = $referral_id;
            }
            // echo '<pre>';print_r($userData);die;

            // Insert user into database
            if ($this->User_model->register_user($userData)) {
                $this->sendActivationEmail($email, $token,$username,$password);
                $this->session->set_flashdata('success', 'You have successfully registered. Verification email sent to your email.Plesae Activate your account.');
                redirect('login');
            } else {
                $this->session->set_flashdata('error', 'Failed to register user');
                redirect($redirect_url);
            }
        }
    }
    public function resendActivationEmail($id){
        $user = $this->User_model->get_user_by_id($id);
        $email = $user['email'];
        $username = $user['full_name'];
        $password = '';
        $token = bin2hex(random_bytes(50));
        $expiry_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $this->db->where('id', $id);
        $this->db->update('users', array('activation_token' => $token,'token_expiry' => $expiry_time));
        $this->sendActivationEmail($email, $token,$username,$password);
        $this->session->set_flashdata('success', 'Activation email sent to your email.Plesae Activate your account.');
        redirect('login');
    }
    public function sendActivationEmail($email, $token,$username,$password){
        $token = $token;
        $username = $username;
        // Prepare email details
        $to_email = $email; // Get this from user input
        $activation_link = base_url()."/activate-account/".$token; // Generate token and link
        
        // Load the view and capture its output
        $data['activation_link'] = $activation_link;
        $data['username'] = $username;
        $email_body = $this->load->view('email_templates/activation_email_template', [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'activation_link' => $activation_link
        ], TRUE);
        $to_email = escapeshellarg($to_email);
        $encoded_email_body = base64_encode($email_body);
        $command = escapeshellcmd("python ./scripts/mail.py {$to_email} {$encoded_email_body}");
        $output = shell_exec($command);
        // echo '<pre>';print_r($output);
    }
    public function sendActivationEmailphp($email, $token,$username){
        
        // Load PHPMailer
        $mail = $this->phpmailer_lib->load();

        try {
            // Set mailer to use PHP's mail() function
            $mail->isMail();  // Use mail() function instead of SMTP
            $data['token'] = $token;  // Pass the token to the view
            $data['username'] = $username;  // Pass the username to the view
            $message = $this->load->view('email_templates/activation_email_template', $data, TRUE);
            // Recipients
            $mail->setFrom('minhaj@fitorealestate.com', 'Fito Realestate');
            $mail->addAddress($email, $username); // Add recipient email

            // Content
            $mail->isHTML(true); // Set email format to HTML
            $mail->Subject = 'Activation Mail';
            $mail->Body    = $message;
            $mail->AltBody = 'This is the plain text version of the email body.';

            // Send email
            if ($mail->send()) {
                echo 'Message has been sent';
            } else {
                echo 'Message could not be sent.';
                echo 'Mailer Error: ' . $mail->ErrorInfo;
            }

        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
	public function doLogin() {
        // Set validation rules
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Validation failed, reload the form with errors
            $this->session->set_flashdata('error', validation_errors());
            redirect('login');
        } else {
            // Retrieve user data from database
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $user = $this->User_model->get_user_by_email($email);

            if ($user && password_verify($password, $user['password'])) {
                $user_id = $user['id'];
                $isEmailVerified = $this->User_model->get_is_email_verified($email);
                if(!$isEmailVerified){
                    $this->session->set_flashdata('error', 'Please check your email and  activate your account.<br>Click <a href="'.base_url('resend-activation-email/').$user_id.'">Here</a> to resend email');
                    redirect('login');
                }    
                // Store user info in session
                $this->session->set_userdata('user_id', $user['id']);
                $this->session->set_userdata('email', $user['email']);
                $this->session->set_userdata('full_name', $user['full_name']);
                $this->session->set_userdata('isAdmin', false);

                // Redirect to dashboard or home
                redirect('dashboard');
            } else {
                // Invalid credentials
                $this->session->set_flashdata('error', 'Invalid email or password.');
                redirect('login');
            }
        }
    }
    public function activateUserAccount($token){
        $user = $this->User_model->get_user_by_token($token);
        if($user){
            $current_datetime = date('Y-m-d H:i:s');
            $expiry_time = $user['token_expiry'];
            $user_id = $user['id'];
            if ($current_datetime < $expiry_time) {
                $this->db->where('id', $user_id);
                $update = $this->db->update('users', array('isVerified' => 1));
                if($update){
                    $this->session->set_flashdata('success', 'Your account is activated.');
                    redirect('login');
                }else{
                    $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
                    redirect('login');
                }
            }else{
                $this->session->set_flashdata('error', 'Activation link is expired.<br>Click <a href="'.base_url('resend-activation-email/').$user_id.'">Here</a> to resend email');
                redirect('login');
            }
        }else{
            $this->session->set_flashdata('error', 'Activation link is invalid');
            redirect('login');
        }
    }
	public function logout() {
        // Clear session data
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('full_name');
        $this->session->sess_destroy();

        redirect('login');
    }
    public function metaApi(){
        $randomString = bin2hex(random_bytes(16));
        // API endpoint
        $url = 'https://mt-manager-api-v1.new-york.agiliumtrade.ai/users/current/mt5/provisioning-profiles/profileId/accounts';
        $authToken = 'eyJhbGciOiJSUzUxMiIsInR5cCI6IkpXVCJ9.eyJfaWQiOiIyOTQ4OTJmYzdmMWNjODdiMmE2MzdhMGJiMGM0ZDMxMCIsInBlcm1pc3Npb25zIjpbXSwiYWNjZXNzUnVsZXMiOlt7ImlkIjoidHJhZGluZy1hY2NvdW50LW1hbmFnZW1lbnQtYXBpIiwibWV0aG9kcyI6WyJ0cmFkaW5nLWFjY291bnQtbWFuYWdlbWVudC1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1yZXN0LWFwaSIsIm1ldGhvZHMiOlsibWV0YWFwaS1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1ycGMtYXBpIiwibWV0aG9kcyI6WyJtZXRhYXBpLWFwaTp3czpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1yZWFsLXRpbWUtc3RyZWFtaW5nLWFwaSIsIm1ldGhvZHMiOlsibWV0YWFwaS1hcGk6d3M6cHVibGljOio6KiJdLCJyb2xlcyI6WyJyZWFkZXIiLCJ3cml0ZXIiXSwicmVzb3VyY2VzIjpbIio6JFVTRVJfSUQkOioiXX0seyJpZCI6Im1ldGFzdGF0cy1hcGkiLCJtZXRob2RzIjpbIm1ldGFzdGF0cy1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoicmlzay1tYW5hZ2VtZW50LWFwaSIsIm1ldGhvZHMiOlsicmlzay1tYW5hZ2VtZW50LWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIiwid3JpdGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19LHsiaWQiOiJjb3B5ZmFjdG9yeS1hcGkiLCJtZXRob2RzIjpbImNvcHlmYWN0b3J5LWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIiwid3JpdGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19LHsiaWQiOiJtdC1tYW5hZ2VyLWFwaSIsIm1ldGhvZHMiOlsibXQtbWFuYWdlci1hcGk6cmVzdDpkZWFsaW5nOio6KiIsIm10LW1hbmFnZXItYXBpOnJlc3Q6cHVibGljOio6KiJdLCJyb2xlcyI6WyJyZWFkZXIiLCJ3cml0ZXIiXSwicmVzb3VyY2VzIjpbIio6JFVTRVJfSUQkOioiXX0seyJpZCI6ImJpbGxpbmctYXBpIiwibWV0aG9kcyI6WyJiaWxsaW5nLWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19XSwidG9rZW5JZCI6IjIwMjEwMjEzIiwiaW1wZXJzb25hdGVkIjpmYWxzZSwicmVhbFVzZXJJZCI6IjI5NDg5MmZjN2YxY2M4N2IyYTYzN2EwYmIwYzRkMzEwIiwiaWF0IjoxNzMwMjY2MTk2LCJleHAiOjE3MzgwNDIxOTZ9.HUrQM_SOTT4wQvD0LcpSY79bnNhDHOg4Zn4mQtHPBmzBpcJguhi02aul1jJ2rTZqXmFFxGJmetJh3bzG0UP1HSSx5Q9wrhXFTONRKiOarFz1j4iVzZ064erKz7UaH-6xHRXmFXMMN5yqu4RIMCCeQ6tytCJImcT6TQPZhlMlC1LjWTmm5VR7qvmgNFnJKjIWMdJePCRf8ltZ7Ql-SohJqkzF7De6ubBYncK3fxu45eh51_UvkCVHjZcvYXGpsrG5ThubPME8kxmdRJ8JuSmxRj9wdfAWNa99QnOqoBpSDwCYV9v7kGzm7b-XjUlgJyCgzQa3b4_S20JfrZiGzjt1D_oIOjwKEIMOwVT3DF_2iiWbgSYQ8LWPQf1xDZDBVmtvgYNYZHYr_5mfINOwYTyFlK2LJBud8ZrknqEtDS-1TyDo2t5Aw0zBZ3cQbQBacfQ2KqEn1an9FJmSaGvdKzK8VkiWGfM84vHpIen4pdBcq6Fc8xZDR6jsdt9J9YiQ5QLfFXVqMrPRFG8wrv9oiC6mwZvztNVHiGm8x7U5ZkcVO6sS2z9scjWgw7it9PuIsG4r5Yvf2xI_dMyeG45OGMAIwLnz7BuEjAInlexJzZV3i3tMnhbIXRmaT1eqr8PQwF5w1HccSGh6d1HfGbxp8Sd5X48yf-z197XLR6UrJd_NWLg'; // Replace with your actual token

        $data = [
            "email" => "example@example.com",
            "leverage" => 10,
            "group" => "Exness-Trial4"
        ];

        // Initialize cURL session
        $ch = curl_init($url);

        // Set the options for cURL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'auth-token: ' . $authToken
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        // Execute cURL request and get response
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        } else {
            echo 'Response:' . $response;
        }

        // Close cURL session
        curl_close($ch);
    }
    public function removeMetaApiAccout(){
        $url = 'https://mt-manager-api-v1.new-york.agiliumtrade.ai/users/current/mt5/provisioning-profiles/profileId/users/51949571';
        $authToken = 'eyJhbGciOiJSUzUxMiIsInR5cCI6IkpXVCJ9.eyJfaWQiOiIyOTQ4OTJmYzdmMWNjODdiMmE2MzdhMGJiMGM0ZDMxMCIsInBlcm1pc3Npb25zIjpbXSwiYWNjZXNzUnVsZXMiOlt7ImlkIjoidHJhZGluZy1hY2NvdW50LW1hbmFnZW1lbnQtYXBpIiwibWV0aG9kcyI6WyJ0cmFkaW5nLWFjY291bnQtbWFuYWdlbWVudC1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1yZXN0LWFwaSIsIm1ldGhvZHMiOlsibWV0YWFwaS1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1ycGMtYXBpIiwibWV0aG9kcyI6WyJtZXRhYXBpLWFwaTp3czpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1yZWFsLXRpbWUtc3RyZWFtaW5nLWFwaSIsIm1ldGhvZHMiOlsibWV0YWFwaS1hcGk6d3M6cHVibGljOio6KiJdLCJyb2xlcyI6WyJyZWFkZXIiLCJ3cml0ZXIiXSwicmVzb3VyY2VzIjpbIio6JFVTRVJfSUQkOioiXX0seyJpZCI6Im1ldGFzdGF0cy1hcGkiLCJtZXRob2RzIjpbIm1ldGFzdGF0cy1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoicmlzay1tYW5hZ2VtZW50LWFwaSIsIm1ldGhvZHMiOlsicmlzay1tYW5hZ2VtZW50LWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIiwid3JpdGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19LHsiaWQiOiJjb3B5ZmFjdG9yeS1hcGkiLCJtZXRob2RzIjpbImNvcHlmYWN0b3J5LWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIiwid3JpdGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19LHsiaWQiOiJtdC1tYW5hZ2VyLWFwaSIsIm1ldGhvZHMiOlsibXQtbWFuYWdlci1hcGk6cmVzdDpkZWFsaW5nOio6KiIsIm10LW1hbmFnZXItYXBpOnJlc3Q6cHVibGljOio6KiJdLCJyb2xlcyI6WyJyZWFkZXIiLCJ3cml0ZXIiXSwicmVzb3VyY2VzIjpbIio6JFVTRVJfSUQkOioiXX0seyJpZCI6ImJpbGxpbmctYXBpIiwibWV0aG9kcyI6WyJiaWxsaW5nLWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19XSwidG9rZW5JZCI6IjIwMjEwMjEzIiwiaW1wZXJzb25hdGVkIjpmYWxzZSwicmVhbFVzZXJJZCI6IjI5NDg5MmZjN2YxY2M4N2IyYTYzN2EwYmIwYzRkMzEwIiwiaWF0IjoxNzMwMjY2MTk2LCJleHAiOjE3MzgwNDIxOTZ9.HUrQM_SOTT4wQvD0LcpSY79bnNhDHOg4Zn4mQtHPBmzBpcJguhi02aul1jJ2rTZqXmFFxGJmetJh3bzG0UP1HSSx5Q9wrhXFTONRKiOarFz1j4iVzZ064erKz7UaH-6xHRXmFXMMN5yqu4RIMCCeQ6tytCJImcT6TQPZhlMlC1LjWTmm5VR7qvmgNFnJKjIWMdJePCRf8ltZ7Ql-SohJqkzF7De6ubBYncK3fxu45eh51_UvkCVHjZcvYXGpsrG5ThubPME8kxmdRJ8JuSmxRj9wdfAWNa99QnOqoBpSDwCYV9v7kGzm7b-XjUlgJyCgzQa3b4_S20JfrZiGzjt1D_oIOjwKEIMOwVT3DF_2iiWbgSYQ8LWPQf1xDZDBVmtvgYNYZHYr_5mfINOwYTyFlK2LJBud8ZrknqEtDS-1TyDo2t5Aw0zBZ3cQbQBacfQ2KqEn1an9FJmSaGvdKzK8VkiWGfM84vHpIen4pdBcq6Fc8xZDR6jsdt9J9YiQ5QLfFXVqMrPRFG8wrv9oiC6mwZvztNVHiGm8x7U5ZkcVO6sS2z9scjWgw7it9PuIsG4r5Yvf2xI_dMyeG45OGMAIwLnz7BuEjAInlexJzZV3i3tMnhbIXRmaT1eqr8PQwF5w1HccSGh6d1HfGbxp8Sd5X48yf-z197XLR6UrJd_NWLg'; // Replace with your actual token

        // Initialize cURL session
        $ch = curl_init($url);

        // Set the options for cURL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'auth-token: ' . $authToken
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([])); // Empty JSON payload

        // Execute cURL request and get response
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        } else {
            echo 'Response:' . $response;
        }

        // Close cURL session
        curl_close($ch);
    }
    public function getMetaApiProfileInfo(){
        $url = 'https://mt-manager-api-v1.new-york.agiliumtrade.ai/users/current/mt5/provisioning-profiles/9246f124-daa2-4668-8f7a-1bdd06f65a61/accounts/51949571/account-information';
        $authToken = 'eyJhbGciOiJSUzUxMiIsInR5cCI6IkpXVCJ9.eyJfaWQiOiJkNmFhNTBhMzcxYzFlNjQ4ZDFmMDc5MDA4NjU0ODFmYyIsInBlcm1pc3Npb25zIjpbXSwiYWNjZXNzUnVsZXMiOlt7ImlkIjoidHJhZGluZy1hY2NvdW50LW1hbmFnZW1lbnQtYXBpIiwibWV0aG9kcyI6WyJ0cmFkaW5nLWFjY291bnQtbWFuYWdlbWVudC1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1yZXN0LWFwaSIsIm1ldGhvZHMiOlsibWV0YWFwaS1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1ycGMtYXBpIiwibWV0aG9kcyI6WyJtZXRhYXBpLWFwaTp3czpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1yZWFsLXRpbWUtc3RyZWFtaW5nLWFwaSIsIm1ldGhvZHMiOlsibWV0YWFwaS1hcGk6d3M6cHVibGljOio6KiJdLCJyb2xlcyI6WyJyZWFkZXIiLCJ3cml0ZXIiXSwicmVzb3VyY2VzIjpbIio6JFVTRVJfSUQkOioiXX0seyJpZCI6Im1ldGFzdGF0cy1hcGkiLCJtZXRob2RzIjpbIm1ldGFzdGF0cy1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoicmlzay1tYW5hZ2VtZW50LWFwaSIsIm1ldGhvZHMiOlsicmlzay1tYW5hZ2VtZW50LWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIiwid3JpdGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19LHsiaWQiOiJjb3B5ZmFjdG9yeS1hcGkiLCJtZXRob2RzIjpbImNvcHlmYWN0b3J5LWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIiwid3JpdGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19LHsiaWQiOiJtdC1tYW5hZ2VyLWFwaSIsIm1ldGhvZHMiOlsibXQtbWFuYWdlci1hcGk6cmVzdDpkZWFsaW5nOio6KiIsIm10LW1hbmFnZXItYXBpOnJlc3Q6cHVibGljOio6KiJdLCJyb2xlcyI6WyJyZWFkZXIiLCJ3cml0ZXIiXSwicmVzb3VyY2VzIjpbIio6JFVTRVJfSUQkOioiXX0seyJpZCI6ImJpbGxpbmctYXBpIiwibWV0aG9kcyI6WyJiaWxsaW5nLWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19XSwidG9rZW5JZCI6IjIwMjEwMjEzIiwiaW1wZXJzb25hdGVkIjpmYWxzZSwicmVhbFVzZXJJZCI6ImQ2YWE1MGEzNzFjMWU2NDhkMWYwNzkwMDg2NTQ4MWZjIiwiaWF0IjoxNzMwMjY3MTEwLCJleHAiOjE3MzgwNDMxMTB9.OQ_aEHhOp6F_RG7eKxbmlMlHZWRGiBXvdNGsiui7qv95da7-6-RSmccLj5JGbNyjwEIKjkJZXbdgpGrOcLJYgQF8v7Wkvh4uYVHKUVjKdx7Xrvs60QvKSDfe_tPO7hOQUTFoTAocv24b4aWr2ZXELJS5-QghoyGJgMht8Z00uCuDlqtvxOVPR-4bkMsX0WC3hA6yWTHZUzZ5yhCLAuy1lO2FYWoBMr-pCgG_AW6n-ehvGfoDOHk7FWapAVN1CK0JuqlobN68vQ1vblIVrrDTmMzpJB01MHJlvYZMG89W35X0Y-mFZOTFv-sPgr0wjN8LwdGLGmZF0IyYgt23evdYpfTkXnkkMo8Tf8tC-RAfCwdGz1pPd3ymoFRdgRW4yPHN4aDfzVzEYqvDWf1eoEfl64tYBf36gEwc9YF84MT1ilmpbEGgqsoq15H53X_mNDR2UBnATIBYBl9c2IJJ694eGw8HkjlaSJWWfk2WltFIv5ZVxICKHe0O0woBvGn-BTmdfVr069Txhpbeq9FQIxG6hSaXk4OjUuIfmbCp4GyJZhtITcppDyD5rqEcvt_RTuI3RHYKb5QWQtzv0JZyeAfX0rNXTGq4z9syzs-3nxg-_Jh8piOC0y3l61FwMLNguM4o8y1dK4DMw03Z0P5IkPSVINZQZKUtjdO2yxsbp65002A'; // Replace with your actual token

        // Initialize cURL session
        $ch = curl_init($url);

        // Set the options for cURL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'auth-token: ' . $authToken
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([])); // Empty JSON payload

        // Execute cURL request and get response
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        } else {
            echo 'Response:' . $response;
        }

        // Close cURL session
        curl_close($ch);
    }
    public function getMetaApiGroupDetails(){
        $url = 'https://mt-manager-api-v1.new-york.agiliumtrade.ai/users/current/mt5/provisioning-profiles/9246f124-daa2-4668-8f7a-1bdd06f65a61/groups';
        $authToken = 'eyJhbGciOiJSUzUxMiIsInR5cCI6IkpXVCJ9.eyJfaWQiOiJkNmFhNTBhMzcxYzFlNjQ4ZDFmMDc5MDA4NjU0ODFmYyIsInBlcm1pc3Npb25zIjpbXSwiYWNjZXNzUnVsZXMiOlt7ImlkIjoidHJhZGluZy1hY2NvdW50LW1hbmFnZW1lbnQtYXBpIiwibWV0aG9kcyI6WyJ0cmFkaW5nLWFjY291bnQtbWFuYWdlbWVudC1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1yZXN0LWFwaSIsIm1ldGhvZHMiOlsibWV0YWFwaS1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1ycGMtYXBpIiwibWV0aG9kcyI6WyJtZXRhYXBpLWFwaTp3czpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1yZWFsLXRpbWUtc3RyZWFtaW5nLWFwaSIsIm1ldGhvZHMiOlsibWV0YWFwaS1hcGk6d3M6cHVibGljOio6KiJdLCJyb2xlcyI6WyJyZWFkZXIiLCJ3cml0ZXIiXSwicmVzb3VyY2VzIjpbIio6JFVTRVJfSUQkOioiXX0seyJpZCI6Im1ldGFzdGF0cy1hcGkiLCJtZXRob2RzIjpbIm1ldGFzdGF0cy1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoicmlzay1tYW5hZ2VtZW50LWFwaSIsIm1ldGhvZHMiOlsicmlzay1tYW5hZ2VtZW50LWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIiwid3JpdGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19LHsiaWQiOiJjb3B5ZmFjdG9yeS1hcGkiLCJtZXRob2RzIjpbImNvcHlmYWN0b3J5LWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIiwid3JpdGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19LHsiaWQiOiJtdC1tYW5hZ2VyLWFwaSIsIm1ldGhvZHMiOlsibXQtbWFuYWdlci1hcGk6cmVzdDpkZWFsaW5nOio6KiIsIm10LW1hbmFnZXItYXBpOnJlc3Q6cHVibGljOio6KiJdLCJyb2xlcyI6WyJyZWFkZXIiLCJ3cml0ZXIiXSwicmVzb3VyY2VzIjpbIio6JFVTRVJfSUQkOioiXX0seyJpZCI6ImJpbGxpbmctYXBpIiwibWV0aG9kcyI6WyJiaWxsaW5nLWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19XSwidG9rZW5JZCI6IjIwMjEwMjEzIiwiaW1wZXJzb25hdGVkIjpmYWxzZSwicmVhbFVzZXJJZCI6ImQ2YWE1MGEzNzFjMWU2NDhkMWYwNzkwMDg2NTQ4MWZjIiwiaWF0IjoxNzMwMjY3MTEwLCJleHAiOjE3MzgwNDMxMTB9.OQ_aEHhOp6F_RG7eKxbmlMlHZWRGiBXvdNGsiui7qv95da7-6-RSmccLj5JGbNyjwEIKjkJZXbdgpGrOcLJYgQF8v7Wkvh4uYVHKUVjKdx7Xrvs60QvKSDfe_tPO7hOQUTFoTAocv24b4aWr2ZXELJS5-QghoyGJgMht8Z00uCuDlqtvxOVPR-4bkMsX0WC3hA6yWTHZUzZ5yhCLAuy1lO2FYWoBMr-pCgG_AW6n-ehvGfoDOHk7FWapAVN1CK0JuqlobN68vQ1vblIVrrDTmMzpJB01MHJlvYZMG89W35X0Y-mFZOTFv-sPgr0wjN8LwdGLGmZF0IyYgt23evdYpfTkXnkkMo8Tf8tC-RAfCwdGz1pPd3ymoFRdgRW4yPHN4aDfzVzEYqvDWf1eoEfl64tYBf36gEwc9YF84MT1ilmpbEGgqsoq15H53X_mNDR2UBnATIBYBl9c2IJJ694eGw8HkjlaSJWWfk2WltFIv5ZVxICKHe0O0woBvGn-BTmdfVr069Txhpbeq9FQIxG6hSaXk4OjUuIfmbCp4GyJZhtITcppDyD5rqEcvt_RTuI3RHYKb5QWQtzv0JZyeAfX0rNXTGq4z9syzs-3nxg-_Jh8piOC0y3l61FwMLNguM4o8y1dK4DMw03Z0P5IkPSVINZQZKUtjdO2yxsbp65002A'; // Replace with your actual token

        // Initialize cURL session
        $ch = curl_init($url);

        // Set the options for cURL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'auth-token: ' . $authToken
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([])); // Empty JSON payload

        // Execute cURL request and get response
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        } else {
            echo 'Response:' . $response;
        }

        // Close cURL session
        curl_close($ch);
    }
    public function readSymbol(){
        
        $url = 'https://mt-market-data-client-api-v1.new-york.agiliumtrade.ai/users/current/accounts/85bcea02-db50-4831-ad07-f7cff68ecabd/symbols/AUDNZD/current-price';
        $authToken = 'eyJhbGciOiJSUzUxMiIsInR5cCI6IkpXVCJ9.eyJfaWQiOiJkNmFhNTBhMzcxYzFlNjQ4ZDFmMDc5MDA4NjU0ODFmYyIsInBlcm1pc3Npb25zIjpbXSwiYWNjZXNzUnVsZXMiOlt7ImlkIjoidHJhZGluZy1hY2NvdW50LW1hbmFnZW1lbnQtYXBpIiwibWV0aG9kcyI6WyJ0cmFkaW5nLWFjY291bnQtbWFuYWdlbWVudC1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1yZXN0LWFwaSIsIm1ldGhvZHMiOlsibWV0YWFwaS1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1ycGMtYXBpIiwibWV0aG9kcyI6WyJtZXRhYXBpLWFwaTp3czpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoibWV0YWFwaS1yZWFsLXRpbWUtc3RyZWFtaW5nLWFwaSIsIm1ldGhvZHMiOlsibWV0YWFwaS1hcGk6d3M6cHVibGljOio6KiJdLCJyb2xlcyI6WyJyZWFkZXIiLCJ3cml0ZXIiXSwicmVzb3VyY2VzIjpbIio6JFVTRVJfSUQkOioiXX0seyJpZCI6Im1ldGFzdGF0cy1hcGkiLCJtZXRob2RzIjpbIm1ldGFzdGF0cy1hcGk6cmVzdDpwdWJsaWM6KjoqIl0sInJvbGVzIjpbInJlYWRlciIsIndyaXRlciJdLCJyZXNvdXJjZXMiOlsiKjokVVNFUl9JRCQ6KiJdfSx7ImlkIjoicmlzay1tYW5hZ2VtZW50LWFwaSIsIm1ldGhvZHMiOlsicmlzay1tYW5hZ2VtZW50LWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIiwid3JpdGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19LHsiaWQiOiJjb3B5ZmFjdG9yeS1hcGkiLCJtZXRob2RzIjpbImNvcHlmYWN0b3J5LWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIiwid3JpdGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19LHsiaWQiOiJtdC1tYW5hZ2VyLWFwaSIsIm1ldGhvZHMiOlsibXQtbWFuYWdlci1hcGk6cmVzdDpkZWFsaW5nOio6KiIsIm10LW1hbmFnZXItYXBpOnJlc3Q6cHVibGljOio6KiJdLCJyb2xlcyI6WyJyZWFkZXIiLCJ3cml0ZXIiXSwicmVzb3VyY2VzIjpbIio6JFVTRVJfSUQkOioiXX0seyJpZCI6ImJpbGxpbmctYXBpIiwibWV0aG9kcyI6WyJiaWxsaW5nLWFwaTpyZXN0OnB1YmxpYzoqOioiXSwicm9sZXMiOlsicmVhZGVyIl0sInJlc291cmNlcyI6WyIqOiRVU0VSX0lEJDoqIl19XSwidG9rZW5JZCI6IjIwMjEwMjEzIiwiaW1wZXJzb25hdGVkIjpmYWxzZSwicmVhbFVzZXJJZCI6ImQ2YWE1MGEzNzFjMWU2NDhkMWYwNzkwMDg2NTQ4MWZjIiwiaWF0IjoxNzMwMjY3MTEwLCJleHAiOjE3MzgwNDMxMTB9.OQ_aEHhOp6F_RG7eKxbmlMlHZWRGiBXvdNGsiui7qv95da7-6-RSmccLj5JGbNyjwEIKjkJZXbdgpGrOcLJYgQF8v7Wkvh4uYVHKUVjKdx7Xrvs60QvKSDfe_tPO7hOQUTFoTAocv24b4aWr2ZXELJS5-QghoyGJgMht8Z00uCuDlqtvxOVPR-4bkMsX0WC3hA6yWTHZUzZ5yhCLAuy1lO2FYWoBMr-pCgG_AW6n-ehvGfoDOHk7FWapAVN1CK0JuqlobN68vQ1vblIVrrDTmMzpJB01MHJlvYZMG89W35X0Y-mFZOTFv-sPgr0wjN8LwdGLGmZF0IyYgt23evdYpfTkXnkkMo8Tf8tC-RAfCwdGz1pPd3ymoFRdgRW4yPHN4aDfzVzEYqvDWf1eoEfl64tYBf36gEwc9YF84MT1ilmpbEGgqsoq15H53X_mNDR2UBnATIBYBl9c2IJJ694eGw8HkjlaSJWWfk2WltFIv5ZVxICKHe0O0woBvGn-BTmdfVr069Txhpbeq9FQIxG6hSaXk4OjUuIfmbCp4GyJZhtITcppDyD5rqEcvt_RTuI3RHYKb5QWQtzv0JZyeAfX0rNXTGq4z9syzs-3nxg-_Jh8piOC0y3l61FwMLNguM4o8y1dK4DMw03Z0P5IkPSVINZQZKUtjdO2yxsbp65002A'; // Replace with your actual token

        // Initialize cURL session
        $ch = curl_init($url);

        // Set the options for cURL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'auth-token: ' . $authToken
        ]);

        // Execute cURL request and get response
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        } else {
            echo 'Response:' . $response;
        }

        // Close cURL session
        curl_close($ch);
    }
}
