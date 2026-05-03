<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?> </title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Vendors Style-->
	<link rel="stylesheet" href="<?php echo base_url('assets/front/') ?>css/vendors_css.css">
	  
      <!-- Style-->  
      <link rel="stylesheet" href="<?php echo base_url('assets/front/') ?>css/style.css">
      <link rel="stylesheet" href="<?php echo base_url('assets/front/') ?>css/skin_color.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body{
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: url('https://i.postimg.cc/FR2vpqbG/black-aesthetic-mountains-4k-9k.jpg') no-repeat;
    background-size: cover;
    background-position: center;
}

.wrapper{
    width: 420px;
    background: transparent;
    border: 2px solid rgba(255, 255, 255, .2);
    backdrop-filter: blur(6px);
    box-shadow: 0 0 10px rgba(255, 255, 255, .2);
    color: #fff;
    padding: 30px 40px;
    border-radius: 10px;
    border: 2px solid #06D001;
    margin: auto;
  height: auto !important;
}

.wrapper h1{
    font-size: 36px;
    text-align: center;
}

.wrapper .input-box{
    position: relative;
    width: 100%;
    height: 50px;
    margin: 30px 0;
}

.input-box input{
    width: 100%;
    height: 100%;
    background: transparent;
    font-size: 16px;
    color: #fff;
    padding: 20px 40px 20px 20px;
    border: none;
    outline: none;
    border: 2px solid rgba(255, 255, 255, .2);
    border-radius: 10px;
    border: 2px solid #06D001;
}

.input-box input::placeholder{
    color: #fff;
}

.input-box i{
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 20px;
}

.wrapper .remember-forget{
    display: flex;
    justify-content: space-between;
    font-size: 14.5px;
    margin: 20px 0 15px;
}

.remember-forget label input{
    accent-color: #fff;
    margin-right: 10px;
}

.remember-forget a{
    color: #fff;
    text-decoration: none;
}

.remember-forget a:hover{
    text-decoration: underline;
}

.wrapper .btn{
    width: 100%;
    height: 45px;
    background: #fff;
    border: none;
    outline: none;
    border-radius: 40px;
    box-shadow: 0 0 10px rgba(0, 0, 0, .1);
    cursor: pointer;
    color: #333;
    font-weight: 600;
    background: #06D001;
    color: #fff;
}

.wrapper .btn:hover{
    background: rgba(255, 255, 255, .2);
    color: #fff;
    border-color: #fff;
}

.wrapper .register-link{
    font-size: 14.5px;
    text-align: center;
    margin: 20px 0 15px;
}

.register-link p a{
    color: #fff;
    text-decoration: none;
    font-weight: 600;
}

.register-link p a:hover{
    text-decoration: underline;
}
.text-primary {
  color: #06D001 !important;
}
@media only screen and (max-width: 600px) {
    .wrapper {
  width: 100%;
  height: 100vh !important;
  border: none;
  padding: 40px 10px;
}
}
    </style>

</head>
<body>
    
    <div class="wrapper">
        <img src="https://crm.testcrm.co.in/images/visionfxtradelogo.png" alt="logo" style="width: 100%;">
            <!-- <h2 class="text-primary">Let's Get Started</h2> -->
			<p class="mt-3">Register a new membership</p>
            
            <?php $this->load->view('front/inc/alert');?>
            <form action="<?php echo base_url('AuthController/doRegister') ?>" method="post">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="referral_id" value="<?= $referral_id ?>" />
                <input type="hidden" name="accountType" value="<?= $accountType ?>" />
            <div class="input-box">
                <input type="text" placeholder="Full Name" name="full_name">
                <i class='bx bxs-user'></i>
            </div>
            <div class="input-box">
                <input type="email" placeholder="Email" name="email">
                <i class='bx bxs-envelope'></i>
            </div>

            <div class="input-box">
                <input type="password" placeholder="Password" name="password">
                <i class='bx bxs-lock-alt' ></i>
            </div>

            <div class="input-box">
                <input type="password" placeholder="Confirm Password" name="cpassword">
                <i class='bx bxs-lock-alt' ></i>
            </div>

            <button type="submit" class="btn">Register</button>
            </form>
            <div class="register-link">
                <p>Already have an account? 
                <a href="<?php echo base_url('login') ?>">Sign In</a></p>
            </div>

    </div>
    <script src="<?php echo base_url('assets/front/') ?>js/vendors.min.js"></script>
	<script src="<?php echo base_url('assets/front/') ?>js/pages/chat-popup.js"></script>
	<script src="<?php echo base_url('assets/front/') ?>js/demo.js"></script>
    <script src="<?php echo base_url('assets/front/') ?>assets/icons/feather-icons/feather.min.js"></script>	<script src="<?php echo base_url('assets/front/') ?>assets/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js"></script>

	<!-- Crypto Admin App -->
	<script src="<?php echo base_url('assets/front/') ?>js/template.js"></script>
	
    <script src="<?php echo base_url('assets/front/') ?>js/pages/toastr.js"></script>
    <script src="<?php echo base_url('assets/front/') ?>js/pages/notification.js"></script>
</body>
</html>