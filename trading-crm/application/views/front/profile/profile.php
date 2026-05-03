<?php $this->load->view('front/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->

<div class="content-wrapper">
    <div class="container-full">
        <div class="content-header">
            <!-- <div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Profile Details</h4>
					
				</div>
				
			</div> -->
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                <div class="box">
				<div class="box-header with-border">
				  <h4 class="box-title">Profile Details</h4>
				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<!-- Nav tabs -->
					<ul class="nav nav-tabs" role="tablist">
						<li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#personal_details" role="tab" aria-selected="true"><span><i class="fa fa-user-o"></i> Personal Details</span></a> </li>
						<li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#bank_details" role="tab" aria-selected="false"><span><i class="fa fa-bank"></i> Bank Details</span></a> </li>
						<li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#wallet_details" role="tab" aria-selected="false"><span><i class="fa fa-bitcoin"></i> Wallet Address</span></a> </li>
					</ul>
					<!-- Tab panes -->
					<div class="tab-content tabcontent-border">
						<div class="tab-pane active" id="personal_details" role="tabpanel">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="row">
                                <div class="col-12">
                                    <form action="<?php echo base_url('UserController/updatePersonalInformation') ?>" method="post" enctype="multipart/form-data" novalidate>
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">First Name <span class="text-danger">*</span></label>
                                                        <input type="text" name="fname" id="fname" class="form-control" value="<?= isset($personal_details['fname']) ? $personal_details['fname'] : '' ?>" required data-validation-required-message="This field is required">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                                        <input type="text" name="lname" id="lname" class="form-control" value="<?= isset($personal_details['lname']) ? $personal_details['lname'] : '' ?>" required data-validation-required-message="This field is required">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                                        <input type="email" name="email" id="email" class="form-control" value="<?php echo $user_details['email'] ?>" readonly required data-validation-required-message="This field is required">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">DOB</span></label>
                                                        <input type="date" name="dob" id="dob" value="<?= isset($personal_details['dob']) ? $personal_details['dob'] : '' ?>" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Contact No</span></label>
                                                        <input type="text" name="contact_no" id="contact_no" class="form-control" value="<?= isset($personal_details['contact_no']) ? $personal_details['contact_no'] : '' ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Education Level</span></label>
                                                        <select id="education_level" name="education_level" class="form-select">
                                                            <option value="">Please select</option>
                                                            <option value="Secondary" <?= isset($personal_details['education_level']) && $personal_details['education_level'] == 'Secondary' ? 'selected' : '' ?>>Secondary</option>
                                                            <option value="High School" <?= isset($personal_details['education_level']) && $personal_details['education_level'] == 'High School' ? 'selected' : '' ?>>High School</option>
                                                            <option value="Bachelor degree" <?= isset($personal_details['education_level']) && $personal_details['education_level'] == 'Bachelor degree' ? 'selected' : '' ?>>Bachelor degree</option>
                                                            <option value="Master degree" <?= isset($personal_details['education_level']) && $personal_details['education_level'] == 'Master degree' ? 'selected' : '' ?>>Master degree</option>
                                                            <option value="Doctorate" <?= isset($personal_details['education_level']) && $personal_details['education_level'] == 'Doctorate' ? 'selected' : '' ?>>Doctorate</option>
                                                            <option value="None" <?= isset($personal_details['education_level']) && $personal_details['education_level'] == 'None' ? 'selected' : '' ?>>None of the above</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">I am Employee</span></label>
                                                        <select id="is_employed" name="is_employed" class="form-select">
                                                            <option value="">Please select</option>
                                                            <option value="Yes" <?= isset($personal_details['is_employed']) && $personal_details['is_employed'] == 'Yes' ? 'selected' : '' ?>>Yes</option>
                                                            <option value="No" <?= isset($personal_details['is_employed']) && $personal_details['is_employed'] == 'None' ? 'No' : '' ?>>No</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="form-label">Id Proof</span></label>
                                                        <input type="file" name="image1" id="image1" class="form-control">
                                                    </div>
                                                </div>
                                                <?= isset($personal_details['id_proof']) && $personal_details['id_proof'] != '' ? '
                                                <div class="col-md-2" style="margin-top: 30px;">
                                                    <a href="javascript:void(0)" onclick="showImageModal(\'' . $personal_details['id_proof'] . '\')">View File</a>
                                                </div>
                                                ' : '
                                                <div class="col-md-2" style="margin-top: 30px;">
                                                    <span class="text-danger">Not uploaded</span>
                                                </div>
                                                ' ?>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="form-label">Address Proof</span></label>
                                                        <input type="file" name="image2" id="image2" class="form-control">
                                                    </div>
                                                </div>
                                                <?= isset($personal_details['address_proof1']) && $personal_details['address_proof1'] != '' ? '
                                                <div class="col-md-2" style="margin-top: 30px;">
                                                    <a href="javascript:void(0)" onclick="showImageModal(\'' . $personal_details['address_proof1'] . '\')">View File</a>
                                                </div>
                                                ' : '
                                                <div class="col-md-2" style="margin-top: 30px;">
                                                    <span class="text-danger">Not uploaded</span>
                                                </div>
                                                ' ?>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="form-label">Address Proof</span></label>
                                                        <input type="file" name="image3" id="image3" class="form-control">
                                                    </div>
                                                </div>
                                                <?= isset($personal_details['address_proof2']) && $personal_details['address_proof2'] != '' ? '
                                                <div class="col-md-2" style="margin-top: 30px;">
                                                    <a href="javascript:void(0)" onclick="showImageModal(\'' . $personal_details['address_proof2'] . '\')">View File</a>
                                                </div>
                                                ' : '
                                                <div class="col-md-2" style="margin-top: 30px;">
                                                    <span class="text-danger">Not uploaded</span>
                                                </div>
                                                ' ?>
                                            </div>
                                        </div>
                                        <!-- /.box-body -->
                                        <div class="box-footer">
                                            <button type="reset" class="btn btn-danger me-1">
                                                <i class="ti-trash"></i> Reset
                                            </button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ti-save-alt"></i> Submit
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                        </div>
                        <!-- /.box-body -->
                    </div>
						</div>
						<div class="tab-pane" id="bank_details" role="tabpanel">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="row">
                                <div class="col-12">
                                    <form action="<?php echo base_url('UserController/updateBankDetails') ?>" method="post" enctype="multipart/form-data" novalidate>
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Bank Name<span class="text-danger">*</span></label>
                                                        <input type="text" name="bank_name" id="bank_name" class="form-control" value="<?= isset($bank_details['bank_name']) ? $bank_details['bank_name'] : '' ?>" required data-validation-required-message="This field is required">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Account Holder Name <span class="text-danger">*</span></label>
                                                        <input type="text" name="account_holder_name" id="account_holder_name" class="form-control" value="<?= isset($bank_details['account_holder_name']) ? $bank_details['account_holder_name'] : '' ?>" required data-validation-required-message="This field is required">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Account No <span class="text-danger">*</span></label>
                                                        <input type="text" name="account_no" id="account_no" class="form-control" value="<?= isset($bank_details['account_no']) ? $bank_details['account_no'] : '' ?>" required data-validation-required-message="This field is required">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">IFSC Code </label>
                                                        <input type="text" name="ifsc_code" id="ifsc_code" class="form-control" value="<?= isset($bank_details['ifsc_code']) ? $bank_details['ifsc_code'] : '' ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Swift Code </label>
                                                        <input type="text" name="swift_code" id="swift_code" class="form-control" value="<?= isset($bank_details['swift_code']) ? $bank_details['swift_code'] : '' ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.box-body -->
                                        <div class="box-footer">
                                            <button type="reset" class="btn btn-danger me-1">
                                                <i class="ti-trash"></i> Reset
                                            </button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ti-save-alt"></i> Submit
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                        </div>
                        <!-- /.box-body -->
                    </div>
						</div>
						<div class="tab-pane" id="wallet_details" role="tabpanel">
                    <div class="box">
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="row">
                                <div class="col-12">
                                    <form action="<?php echo base_url('UserController/updateUserWallet') ?>" method="post" enctype="multipart/form-data" novalidate>
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                        <div class="box-body">
                                            <div class="row">
                                                <?php
                                                foreach ($wallet_details as $key => $value){
                                                    ?>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="form-label"><?php echo $value['payment_method_name'] ?> Wallet Address</label>
                                                            <input type="text" name="wallet_address[<?php echo $value['payment_method_id'] ?>]" value="<?php echo $value['wallet_address'] ?>" class="form-control" placeholder="<?php echo $value['payment_method_name'] ?> Wallet Address" >
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <!-- /.box-body -->
                                        <div class="box-footer">
                                            <button type="reset" class="btn btn-danger me-1">
                                                <i class="ti-trash"></i> Reset
                                            </button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ti-save-alt"></i> Submit
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                        </div>
                        <!-- /.box-body -->
                    </div>
						</div>
					</div>
				</div>
				<!-- /.box-body -->
			  </div>

                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
</div>
<!-- /.content-wrapper -->


<!-- The Modal -->
<div class="modal" id="imageModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal body -->
      <div class="modal-body" id="modalImageSection" style="padding: 0 !important;">
        
      </div>

    </div>
  </div>
</div>
<?php $this->load->view('front/inc/footer.php') ?>

</div>
<!-- ./wrapper -->

<?php $this->load->view('front/inc/footer_links.php') ?>

</body>

</html>
<script type="text/javascript">
function showImageModal(image){
	$('#modalImageSection').html(`<img src="<?php echo base_url('uploads/profile/') ?>${image}" style="width:100%" />`);
	$('#imageModal').modal('show');
}
</script>