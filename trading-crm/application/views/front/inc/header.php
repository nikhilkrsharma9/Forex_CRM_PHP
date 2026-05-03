<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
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
	<!--amcharts -->
	<link href="<?php echo base_url('assets/front/') ?>www.amcharts.com/lib/3/plugins/export/export.css" rel="stylesheet" type="text/css" /> 
	  
	<!-- Style-->  
	<link rel="stylesheet" href="<?php echo base_url('assets/front/') ?>css/style.css">
	<link rel="stylesheet" href="<?php echo base_url('assets/front/') ?>css/skin_color.css">
	<link rel="stylesheet" href="<?php echo base_url('assets/front/') ?>css/custom37.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<style>
		.theme-warning .bg-warning-light {
			background-color: #eff7ff !important;
			color: #6993ff;
			font-size: 26px;
			font-weight: bolder;
		}
		.sidemenuContent{
			width: 140px;
			margin: auto;
			border: 1px solid #06D001 !important;
			/* box-shadow: 0 0 5px #06D001, 0 0 5px inset !important; */
			padding: 14px 33px 5px 33px;
			border-radius: 10px;
			color: #06D001;
		}
		.sidemenuContent svg{
			height: 40px !important;
		}
		.sidemenuContent p{
			white-space: normal;
			text-align: center;
		}
		/* .main-sidebar {
  			width: 150px;
		} */
		.dark-skin .sidebar a {
  color: #06d001;
}
.dark-skin .box .box-footer {background-color: transparent !important;border: none !important;}

.green_action_btn{
	background: #06d001;
  color: #fff !important;
  padding: 1px 4px 2px;
  border-radius: 2px;
}
#loader {
            display: none; /* Initially hidden */
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            font-size: 20px;
            color: #000;
            background: rgba(255, 255, 255, 0.7);
            padding: 10px;
            border-radius: 5px;
            z-index: 1000; /* High z-index to overlay everything */
        }

		/* menu hover css */

.hover-list {
    display: none; /* Hide the list by default */
    margin: 0;
    padding: 0;
    position: absolute;
    top: 0;
	left: 50%;
	background-color: #060610d9;
    list-style-type: none;
    padding: 10px;
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
    z-index: 1;
}

.hover-list li {
    padding: 8px 12px;
}

.hover-list li:hover {
    background-color: #ddd;
}

/* Show the list when hovering over the hover-box */
.hover-box:hover .hover-list {
    display: block;
}
		/* menu hover css */

.content {
  padding: 0;
		}
	</style>
     
  </head>

<body class="hold-transition dark-skin sidebar-mini hidden theme-warning fixed">
	
<div class="wrapper">
	<div id="loader"></div>
	
  <header class="main-header bb-1">
	<div class="d-flex align-items-center logo-box justify-content-start bx-1">	
		<!-- Logo -->
		<a href="<?php echo base_url('dashboard') ?>" class="logo">
		  <!-- logo-->
		  <div class="logo-mini w-30">
			  <!-- <span class="light-logo"><img src="https://crm.testcrm.co.in/images/visionfxtradelogo.png" alt="logo"></span> -->
			  <span class="dark-logo"><img src="https://crm.testcrm.co.in/images/visionfxtradelogo.png" alt="logo"></span>
		  </div>
		  <div class="logo-lg">
			  <!-- <span class="light-logo"><img src="https://crm.testcrm.co.in/images/visionfxtradelogo.png" alt="logo"></span> -->
			  <span class="dark-logo"><img src="https://crm.testcrm.co.in/images/visionfxtradelogo.png" alt="logo"></span>
		  </div>
		</a>	
	</div>  
    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
	  <div class="app-menu">
		<ul class="header-megamenu nav">
			<li class="btn-group nav-item">
				<a href="#" class="waves-effect waves-light nav-link push-btn btn-primary-light" data-toggle="push-menu" role="button" title="Menu">
					<i data-feather="align-left"></i>
			    </a>
			</li>
			<!-- <li class="btn-group nav-item d-none d-xl-inline-block">
				<a href="contact_app_chat.html" class="waves-effect waves-light nav-link svg-bt-icon btn-primary-light" title="Chat">
					<i data-feather="message-circle"></i>
			    </a>
			</li>
			<li class="btn-group nav-item d-none d-xl-inline-block">
				<a href="mailbox.html" class="waves-effect waves-light nav-link svg-bt-icon btn-primary-light" title="Mailbox">
					<i data-feather="at-sign"></i>
			    </a>
			</li>
			<li class="btn-group nav-item d-none d-xl-inline-block">
				<a href="extra_taskboard.html" class="waves-effect waves-light nav-link svg-bt-icon btn-primary-light" title="Taskboard">
					<i data-feather="clipboard"></i>
			    </a>
			</li> -->
		</ul> 
	  </div>
		
      <div class="navbar-custom-menu r-side">
        <ul class="nav navbar-nav">		  
			<!-- <li class="btn-group d-lg-inline-flex d-none">
				<div class="app-menu">
					<div class="search-bx mx-5">
						<form>
							<div class="input-group">
							  <input type="search" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
							  <div class="input-group-append">
								<button class="btn" type="submit" id="button-addon3"><i data-feather="search"></i></button>
							  </div>
							</div>
						</form>
					</div>
				</div>
			</li> -->
			<li class="btn-group nav-item d-lg-inline-flex d-none">
				<a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link full-screen btn-primary-light" title="Full Screen">
					<i data-feather="maximize"></i>
			    </a>
			</li>
		  <!-- Notifications -->
		  <li class="dropdown notifications-menu">
			<a href="#" class="waves-effect waves-light dropdown-toggle btn-primary-light" data-bs-toggle="dropdown" title="Notifications">
			  <i data-feather="bell"></i>
			</a>
			<ul class="dropdown-menu animated bounceIn">

			  <li class="header">
				<div class="p-20">
					<div class="flexbox">
						<div>
							<h4 class="mb-0 mt-0">Notifications</h4>
						</div>
						<div>
							<a href="#" class="text-danger">Clear All</a>
						</div>
					</div>
				</div>
			  </li>

			  <!--  -->
			</ul>
		  </li>	
		  
	      <!-- User Account-->
          <li class="dropdown user user-menu">
            <a href="#" class="waves-effect waves-light dropdown-toggle btn-primary-light" data-bs-toggle="dropdown" title="User">
				<i data-feather="user"></i>
            </a>
            <ul class="dropdown-menu animated flipInX">
              <li class="user-body">
				 <a class="dropdown-item" href="<?php echo base_url('profile') ?>"><i class="ti-user text-muted me-2"></i> Profile</a>
				 <a class="dropdown-item" href="#"><i class="ti-wallet text-muted me-2"></i> My Wallet</a>
				 <a class="dropdown-item" href="#"><i class="ti-settings text-muted me-2"></i> Settings</a>
				 <div class="dropdown-divider"></div>
				 <a class="dropdown-item" href="<?php echo base_url('logout') ?>"><i class="ti-lock text-muted me-2"></i> Logout</a>
              </li>
            </ul>
          </li>	
		  
          <!-- Control Sidebar Toggle Button -->
          <!-- <li>
              <a href="#" data-toggle="control-sidebar" title="Setting" class="waves-effect waves-light btn-primary-light">
			  	<i data-feather="settings"></i>
			  </a>
          </li> -->
			
        </ul>
      </div>
    </nav>
  </header>
  
  <aside class="main-sidebar be-1">
    <!-- sidebar-->
    <section class="sidebar position-relative">	
	  	<div class="multinav">
		  <div class="multinav-scroll" style="height: 100%;">	
			  <!-- sidebar menu-->
			  <ul class="sidebar-menu" data-widget="tree">
				<li>
					<a href="<?php echo base_url('dashboard') ?>">
						<div class="sidemenuContent">
							<i data-feather="monitor"></i>
							<p>Dashboard</p>
						</div>
					</a>
				</li>
				<li>
					<a href="javascript:void(0)">
						<div class="sidemenuContent hover-box">
							<i data-feather="dollar-sign"></i>
							<p>Financial Operations</p>
							<ul class="hover-list">
								<li><a href="<?php echo base_url('deposit') ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Deposite</a></li>
								<li><a href="<?php echo base_url('withdraw') ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Witdrawal</a></li>
								<li><a href="<?php echo base_url('transfer') ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Transfer</a></li>
							</ul>
						</div>
					</a>
				</li>
				<li>
					<a href="javascript:void(0)">
						<div class="sidemenuContent hover-box">
							<i data-feather="user"></i>
							<p>My Account</p>
							<ul class="hover-list">
								<li><a href="<?php echo base_url('open-new-account') ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Open New Account</a></li>
								<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Account List</a></li>
								<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Trading Contest</a></li>	
							</ul>
						</div>
					</a>
				</li>
				<li>
					<a href="#">
						<div class="sidemenuContent hover-box">
							<i data-feather="users"></i>
							<p>Partner Zone</p>
							<ul class="hover-list">
								<li><a href="<?php echo base_url('open-new-ib-account') ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Open New IB Account</a></li>
								<li><a href="<?php echo base_url('partner-dashboard') ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Partner Dashboard</a></li>
								<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Multi Level IB</a></li>	
								<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>IB Accounts</a></li>	
								<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Auto Rebate Report</a></li>	
								<li><a href="<?php echo base_url('master-ib-config') ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Master IB setting</a></li>		
							</ul>
						</div>
					</a>
				</li>
				<li>
					<a href="#">
						<div class="sidemenuContent">
							<i data-feather="refresh-ccw"></i>
							<p>Copy Trading</p>
						</div>
					</a>
				</li>
				<li>
					<a href="#">
						<div class="sidemenuContent">
							<i data-feather="alert-triangle"></i>
							<p>Trading Signals</p>
						</div>
					</a>
				</li>
				<li>
					<a href="#">
						<div class="sidemenuContent">
							<i data-feather="grid"></i>
							<p>Reffer A Friend</p>
						</div>
					</a>
				</li>
				<!-- <li class="treeview">
				  <a href="#">
					<i data-feather="monitor"></i>
					<span>Dashboard </span>
				  </a>
				</li>
				<li class="treeview">
				  <a href="#">
				  <i data-feather="dollar-sign"></i>
					<span>Financial Operations</span>
					<span class="pull-right-container">
					  <i class="fa fa-angle-right pull-right"></i>
					</span>
				  </a>
				  <ul class="treeview-menu">
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Deposite</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Witdrawal</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Transfer</a></li>
				  </ul>
				</li> 
				<li class="treeview">
				  <a href="#">
					<i data-feather="user"></i>
					<span>My Accounts</span>
					<span class="pull-right-container">
					  <i class="fa fa-angle-right pull-right"></i>
					</span>
				  </a>
				  <ul class="treeview-menu">
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Open New Account</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Account List</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Trading Contest</a></li>	
				  </ul>
				</li>
				<li class="treeview">
				  <a href="#">
					<i data-feather="inbox"></i>
					<span>Trading Platform </span>
				  </a>
				</li>
				<li class="treeview">
				  <a href="#">
					<i data-feather="users"></i>
					<span>Partner Zone</span>
					<span class="pull-right-container">
					  <i class="fa fa-angle-right pull-right"></i>
					</span>
				  </a>
				  <ul class="treeview-menu">
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Open a New IB Account</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Partner Dashboard</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>IB Accounts</a></li>	
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Auto Rebate Report</a></li>	
				  </ul>
				</li>
				<li class="treeview">
				  <a href="#">
					<i data-feather="refresh-ccw"></i>
					<span>Copy Trading</span>
					<span class="pull-right-container">
					  <i class="fa fa-angle-right pull-right"></i>
					</span>
				  </a>
				  <ul class="treeview-menu">
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Rating</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Copier Area</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Master Area</a></li>
					<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Terms & Conditions</a></li>
				  </ul>
				</li> 
				<li>
				  <a href="#">
					<i data-feather="alert-triangle"></i>
					<span>Trading Signals</span>
				  </a>
				</li> 
				<li>
				  <a href="#">
					<i data-feather="grid"></i>
					<span>Refer A Friend</span>
				  </a>
				</li> 
				<li>
				  <a href="#">
					<i data-feather="sliders"></i>
					<span>Support</span>
				  </a>
				</li>  	      -->
			  </ul>
			  
			  <!-- <div class="sidebar-widgets">
				<div class="mx-25 mb-30 p-30 text-center bg-primary-light rounded5">
					<img src="<?php echo base_url('assets/front/') ?>images/trophy.png" alt="">
					<h4 class="my-3 fw-500 text-uppercase text-primary">Start Trading</h4>
					<span class="fs-12 d-block mb-3 text-black-50">Offering discounts for better online a store can loyalty weapon into driving</span>
					<button type="button" class="waves-effect waves-light btn btn-sm btn-primary mb-5">Invest Now</button>
				</div>
				<div class="copyright text-center m-25">
					<p><strong class="d-block">Crypto Admin Dashboard</strong> © 2024 All Rights Reserved</p>
				</div>
			  </div> -->
		  </div>
		</div>
    </section>
  </aside>