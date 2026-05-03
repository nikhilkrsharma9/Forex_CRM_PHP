<?php if ($this->session->flashdata('success')): ?>						
<div class="row">
    <div class="col-12">
        <div id="" class="myadmin-alert myadmin-alert-img alert-success myadmin-alert-top-right" style="display: block;background: #57ff53 !important;"> 
            <img src="<?php echo base_url('assets/front/') ?>img/icons/success.png" class="img" alt="img">
            <a href="#" class="closed">&times;</a>
            <h4>You have a Message!</h4> <?= $this->session->flashdata('success') ?>
        </div>
    </div>
</div>
<?php endif;
 if ($this->session->flashdata('error')): ?>
<div class="row">
    <div class="col-12">
        <div id="" class="myadmin-alert myadmin-alert-img alert-success myadmin-alert-top-right" style="display: block;background: #dc3545 !important;"> 
            <img src="<?php echo base_url('assets/front/') ?>img/icons/error.png" class="img" alt="img">
            <a href="#" class="closed">&times;</a>
            <h4>You have a Message!</h4> <?= $this->session->flashdata('error') ?>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row" id="success_toast">
    <div class="col-12">
        <div id="" class="myadmin-alert myadmin-alert-img alert-success myadmin-alert-top-right" style="display: none;background: #57ff53 !important;"> 
            <img src="<?php echo base_url('assets/front/') ?>img/icons/success.png" class="img" alt="img">
            <a href="#" class="closed">&times;</a>
            <h4>You have a Message!</h4><span id="success_toast_message"></span>
        </div>
    </div>
</div>


<div class="row" id="error_toast">
    <div class="col-12">
        <div id="" class="myadmin-alert myadmin-alert-img alert-success myadmin-alert-top-right" style="display: none;background: #dc3545 !important;"> 
            <img src="<?php echo base_url('assets/front/') ?>img/icons/error.png" class="img" alt="img">
            <a href="#" class="closed">&times;</a>
            <h4>You have a Message!</h4> <span id="error_toast_message"></span>
        </div>
    </div>
</div>