<?php $this->load->view('front/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->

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
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <h5>Selected account</h5>
                                    <div class="controls">
                                        <select required class="form-select" disabled>
                                            <option value="<?php echo $ibAccount['MT5Account'] ?>"><?php echo $ibAccount['MT5Account'] ?></option>
                                        </select>
                                        <span>Rewards will be recieved in the selected account</span>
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

            <!-- Master IB Account Section -->
             
            <?php
            if($masterIbAccount){
                ?>
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title">Master IB Account Details</h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <h5>Selected account</h5>
                                    <div class="controls">
                                        <select required class="form-select" disabled>
                                            <option value="<?php echo $masterIbAccount['MT5Account'] ?>"><?php echo $masterIbAccount['MT5Account'] ?></option>
                                        </select>
                                        <span>Rewards will be recieved in the selected account</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h3><i class="fa fa-check-circle" style="color: #06D001 !important;"></i> You are Master IB now. </h3>
                            </div>
                            <div class="col-md-12">
                                <p><i class="fa fa-handshake-o" style="color: #06D001 !important;"></i> Referral Link : <span id="referral_link"><?php echo base_url('register/').$masterIbAccount['MT5Account'] ?></span> <a href="javascript:void(0)"><span onclick="copyToCliopboard('referral_link')"><i class="fa fa-copy"></i></span></a></p>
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
                                <h3><i class="fa fa-times-circle text-danger"></i> You are not IB. </h3>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <a href="<?=  base_url('UserController/addNewMasterIBAccount') ?>"><button type="submit" class="btn btn-primary">
                            <i class="ti-save-alt"></i> Create An IB Account
                        </button></a>
                    </div>
                </div>
                <!-- /.box -->
                <?php
            }
            ?>
            <!-- Master IB Account Section -->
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