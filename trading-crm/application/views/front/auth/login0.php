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

	<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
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
								<h2 class="text-primary">Let's Get Started</h2>
								<p class="mb-0">Sign in to continue.</p>
								<?php if ($this->session->flashdata('success')): ?>
									<div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
								<?php endif; ?>

								<?php if ($this->session->flashdata('error')): ?>
									<div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
								<?php endif; ?>							
							</div>
							<div class="p-40">
								<form action="<?php echo base_url('AuthCOntroller/doLogin') ?>" method="post">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
									<div class="form-group">
									<label for="email" class="block text-sm font-medium leading-6 text-white-900">Email address</label>
										<div class="input-group mb-3 mt-2">
											<span class="input-group-text bg-transparent"><i class="ti-user"></i></span>
											<input type="text" name="email" class="form-control ps-15 bg-transparent" placeholder="Username">
										</div>
									</div>
									<label for="email" class="block text-sm font-medium leading-6 text-white-900">Password</label>
										<div class="input-group mb-3 mt-2">
										<div class="input-group mb-3">
											<span class="input-group-text  bg-transparent"><i class="ti-lock"></i></span>
											<input type="password" name="password" class="form-control ps-15 bg-transparent" placeholder="Password">
										</div>
									</div>
									  <div class="row">
										<div class="col-6"></div>
										<!-- /.col -->
										<div class="col-6">
										 <div class="fog-pwd text-end">
											<a href="javascript:void(0)" class="hover-warning"><i class="ti ti-locked"></i> Forgot pwd?</a><br>
										  </div>
										</div>
										<!-- /.col -->
										<div class="col-12 text-center">
										  <button type="submit" class="btn btn-info mt-10" style="width: 100%;margin: 5px 0px;">Login</button>
										</div>
										<!-- /.col -->
									  </div>
								</form>	
								<div class="text-center">
									<p class="mt-15 mb-0">Don't have an account? <a href="<?php echo base_url('register') ?>" class="text-warning ms-5">Sign Up</a></p>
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
