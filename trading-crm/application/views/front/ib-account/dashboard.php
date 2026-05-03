<?php $this->load->view('front/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->
<style>
        /* Custom CSS for textured background */
        .card-texture {
            /* background-image: url('https://bgfons.com/d/pattern_texture1163.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center; */
            border-radius: 15px;
            padding: 20px;
            color: white; /* Set text color depending on texture */
            padding: 0 !important;
        }
        .card-body {
  padding: 10px 10px 0px 10px;
}
.theme-warning .btn-primary {
  background-color: #06bc02;
  border-color: #06bc02;
  color: #ffffff;
  width: 100%;
  margin-top: 8px;
}
    </style>
<div class="content-wrapper">
    <div class="container-full">
        <!-- Main content -->
        <section class="content">
        <?php $this->load->view('front/inc/alert') ?>
        
            <?php
            if($ibAccount){
                ?>
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title">IB Account Details</h4>
                    </div>
                    <div class="box-body">    
                        <div class="row justify-content-center">
                            <div class="col-md-3">
                                <div class="card card-texture">
                                    <div class="card-body">
                                        <h5 class="card-title">Partner Account No.</h5>
                                        <p class="card-text"><?php echo $ibAccount['MT5Account'] ?></p>
                                        
                                    </div>
                                    <div class="card-foot">
                                        <a href="#" class="btn btn-primary">Apply for Rebate</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card card-texture">
                                    <div class="card-body">
                                        <h5 class="card-title" id="available_balance">$0</h5>
                                        <p class="card-text">Available Balance</p>
                                    </div>
                                    <div class="card-foot">
                                        <a href="#" class="btn btn-primary">Transfer Rebate</a>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card card-texture">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Commission</h5>
                                        <p class="card-text" id="total_commission">$0</p>
                                    </div>
                                    <div class="card-foot">
                                        <a href="#" class="btn btn-primary">Withdraw Rebate</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card card-texture">
                                    <div class="card-body">
                                        <h5 class="card-title" id="total_volume">0</h5>
                                        <p class="card-text">Total Volume</p>
                                    </div>
                                    <div class="card-foot">
                                        <a href="#" class="btn btn-primary">Trade Report </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h3><i class="fa fa-check-circle" style="color: #06D001 !important;"></i> You are an IB now. </h3>
                            </div>
                            <div class="col-md-12">
                                <p><i class="fa fa-handshake-o" style="color: #06D001 !important;"></i> Referral Link : <span id="referral_link"><?php echo base_url('register/').$ibAccount['MT5Account'] ?></span> <a href="javascript:void(0)"><span onclick="copyToCliopboard('referral_link')"><i class="fa fa-copy"></i></span></a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.box -->
                <?php
            }else{
                ?>
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title">Create IB Account</h4>
                        <?php $this->load->view('front/inc/alert') ?>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h3><i class="fa fa-times-circle text-danger"></i> You are not IB. </h3>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <a href="<?=  base_url('UserController/addNewIBAccount') ?>"><button type="submit" class="btn btn-primary">
                            <i class="ti-save-alt"></i> Create An IB Account
                        </button></a>
                    </div>
                </div>
                <!-- /.box -->
                <?php
            }
            ?>

            <!-- Master Ib section -->
             
        
            <?php
            if($masterIbAccount){
                ?>
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title"> Master IB Account Details</h4>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">    
                        <div class="row justify-content-center">
                            <div class="col-md-3">
                                <div class="card card-texture">
                                    <div class="card-body">
                                        <h5 class="card-title">Partner Account No.</h5>
                                        <p class="card-text"><?php echo $masterIbAccount['MT5Account'] ?></p>
                                        
                                    </div>
                                    <div class="card-foot">
                                        <a href="#" class="btn btn-primary">Apply for Rebate</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card card-texture">
                                    <div class="card-body">
                                        <h5 class="card-title" id="available_balance1">$0</h5>
                                        <p class="card-text">Available Balance</p>
                                    </div>
                                    <div class="card-foot">
                                        <a href="#" class="btn btn-primary">Transfer Rebate</a>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card card-texture">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Commission</h5>
                                        <p class="card-text" id="total_commission1">$0</p>
                                    </div>
                                    <div class="card-foot">
                                        <a href="#" class="btn btn-primary">Withdraw Rebate</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card card-texture">
                                    <div class="card-body">
                                        <h5 class="card-title" id="total_volume1">0</h5>
                                        <p class="card-text">Total Volume</p>
                                    </div>
                                    <div class="card-foot">
                                        <a href="#" class="btn btn-primary">Trade Report </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h3><i class="fa fa-check-circle" style="color: #06D001 !important;"></i> You are an IB now. </h3>
                            </div>
                            <div class="col-md-12">
                                <p><i class="fa fa-handshake-o" style="color: #06D001 !important;"></i>Master Referral Link : <span id="referral_link"><?php echo base_url('register/').$masterIbAccount['MT5Account'] ?></span> <a href="javascript:void(0)"><span onclick="copyToCliopboard('referral_link')"><i class="fa fa-copy"></i></span></a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.box -->
                <?php
            }else{
                ?>
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title">Create Master IB Account</h4>
                        <?php $this->load->view('front/inc/alert') ?>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h3><i class="fa fa-times-circle text-danger"></i> You are not Master IB. </h3>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <a href="<?=  base_url('UserController/addNewMasterIBAccount') ?>"><button type="submit" class="btn btn-primary">
                            <i class="ti-save-alt"></i> Create A Master IB Account
                        </button></a>
                    </div>
                </div>
                <!-- /.box -->
                <?php
            }
            ?>
            <!-- Master Ib section -->
        </section>
        <!-- /.content -->
    </div>
</div>
<!-- /.content-wrapper -->

<?php $this->load->view('front/inc/footer.php') ?>

</div>
<!-- ./wrapper -->

<?php $this->load->view('front/inc/footer_links.php') ?>


</body>

</html>
<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" id="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
<script>
function copyToCliopboard(id){
	const textToCopy = document.getElementById(id).textContent;
	navigator.clipboard.writeText(textToCopy).then(function() {
        alert('Referral Link copied successfully!');
    }).catch(function(error) {
		console.log('Failed to copy text: ' + error);
    });
}
</script>
<script type="text/javascript">
	$(document).ready(function() {
		getDashboardData();
	});

	function getDashboardData() {
		var csrf_token = $('#csrf_token').val();
		$.ajax({
			url: '<?php echo base_url('UserController/getPartnerDashboardData') ?>', // Replace with your server URL
			type: 'POST',
			data: {
				'<?= $this->security->get_csrf_token_name(); ?>': csrf_token
			},
			dataType: 'json', // Expect JSON response
			success: function(response) {
				$('#available_balance').html('$' + response['available_balance']);
				$('#total_commission').html('$' + response['total_commission']);
				$('#total_volume').html(response['total_volume']);
				$('#total_commission1').html('$' + response['total_master_commission']);
				$('#total_volume1').html(response['total_master_commission']);
			},
			error: function(xhr, status, error) {
				console.log(error);
			}
		});
	}
</script>