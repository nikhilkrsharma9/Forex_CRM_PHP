<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="<?php echo base_url('assets/front/') ?>images/favicon.ico">

    <title><?php echo $page_title ?> </title>
  
	<!-- Vendors Style-->
	<link rel="stylesheet" href="<?php echo base_url('assets/front/') ?>css/vendors_css.css">
	  
	<!-- Style-->  
	<link rel="stylesheet" href="<?php echo base_url('assets/front/') ?>css/style.css">
	<link rel="stylesheet" href="<?php echo base_url('assets/front/') ?>css/skin_color.css">	

</head>
	
<body class="hold-transition theme-primary bg-img" style="background-image: url(<?php echo base_url('assets/front/') ?>img/auth-bg.jpg)">
	
	
<div class="container h-p100">
		<div class="row align-items-center justify-content-md-center h-p100">
			
			<div class="col-12">
				<div class="row justify-content-center g-0">
					<div class="col-lg-5 col-md-5 col-12">
						<div class="bg-dark rounded10 shadow-lg">
							<div class="content-top-agile p-20 pb-0">
								<h2 class="text-primary">Get started with Us</h2>
								<p class="mb-0">Register a new membership</p>
								<?php if ($this->session->flashdata('success')): ?>
									<div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
								<?php endif; ?>

								<?php if ($this->session->flashdata('error')): ?>
									<div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
								<?php endif; ?>
						
							</div>
							<div class="p-40">
								<form action="<?php echo base_url('AuthController/doRegister') ?>" method="post">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
									<div class="form-group">
										<div class="input-group mb-3">
											<span class="input-group-text bg-transparent"><i class="ti-user"></i></span>
											<input type="text" class="form-control ps-15 bg-transparent" placeholder="Full Name" name="full_name" required>
										</div>
									</div>
									<div class="form-group">
										<div class="input-group mb-3">
											<span class="input-group-text bg-transparent"><i class="ti-email"></i></span>
											<input type="email" class="form-control ps-15 bg-transparent" placeholder="Email" name="email" required>
										</div>
									</div>
									<div class="form-group">
										<div class="input-group mb-3">
											<span class="input-group-text bg-transparent"><i class="ti-lock"></i></span>
											<input type="password" class="form-control ps-15 bg-transparent" placeholder="Password" name="password" required>
										</div>
									</div>
									<div class="form-group">
										<div class="input-group mb-3">
											<span class="input-group-text bg-transparent"><i class="ti-lock"></i></span>
											<input type="password" class="form-control ps-15 bg-transparent" placeholder="Retype Password" name="cpassword" required>
										</div>
									</div>
									  <div class="row">
										<div class="col-12">
										  <div class="checkbox">
											<input type="checkbox" id="basic_checkbox_1" name="terms" required>
											<label for="basic_checkbox_1">I agree to the <a href="#" class="text-warning"><b>Terms & Conditions.</b></a></label>
										  </div>
										</div>
										<!-- /.col -->
										<div class="col-12 text-center">
										  <button type="submit" class="btn btn-info margin-top-10" style="width: 100%;margin: 5px 0px;">Register</button>
										</div>
										<!-- /.col -->
									  </div>
								</form>				
								<div class="text-center">
									<p class="mt-15 mb-0">Already have an account?<a href="<?php echo base_url('login') ?>" class="text-danger ms-5"> Sign In</a></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>			
		</div>
	</div>


	<!-- Vendor JS -->
	<script src="<?php echo base_url('assets/front/') ?>js/vendors.min.js"></script>
	<script src="<?php echo base_url('assets/front/') ?>js/pages/chat-popup.js"></script>
	<script src="<?php echo base_url('assets/front/') ?>js/demo.js"></script>
    <script src="<?php echo base_url('assets/front/') ?>assets/icons/feather-icons/feather.min.js"></script>	

</body>
</html>
