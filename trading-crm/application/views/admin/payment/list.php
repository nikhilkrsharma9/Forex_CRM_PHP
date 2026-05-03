<?php $this->load->view('admin/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="box" id="addFormSection">
				<div class="box-header with-border">
					<h4 class="box-title">Add New Payment Method</h4>
				</div>
				<!-- /.box-header -->
				<form action="<?php echo base_url('admin/PaymentController/add') ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="box-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Name:</label>
									<input type="text" name="payment_name" id="payment_name" class="form-control" placeholder="Payment Method Name" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
                                    <label class="form-label">Payment Type:</label>
										<select name="method_type" id="method_type" onchange="showAddAccountDetailsForm()" required class="form-select">
											<option value="">Select Type</option>
											<option value="bank">Bank</option>
											<option value="crypto">Cryptocurrency</option>
										</select>
								</div>
							</div>
						</div>
                        <div class="row" id="addBankTypeMethod" style="display: none;">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Bank Name:</label>
									<input type="text" name="bank_name" id="bank_name" class="form-control" placeholder="Bank Name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Account Holder Name:</label>
									<input type="text" name="account_holder_name" id="account_holder_name" class="form-control" placeholder="Account Holder Name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">IFSC Code:</label>
									<input type="text" name="ifsc_code" id="ifsc_code" class="form-control" placeholder="IFSC Code">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Account_no:</label>
									<input type="text" name="account_no" id="account_no" class="form-control" placeholder="Account_no">
								</div>
							</div>
                        </div>
                        <div class="row" id="addCryptoTypeMethod" style="display: none;">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Wallet Address:</label>
									<input type="text" name="wallet_address" id="wallet_address" class="form-control" placeholder="Wallet Address">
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
							<i class="ti-save-alt"></i> Save
						</button>
					</div>
				</form>
			</div>
			<!-- /.box -->
			<div class="box" id="updateFormSection" style="display: none;">
				<div class="box-header with-border">
					<h4 class="box-title">Update Payment Method
					</h4>
					<button type="button" class="btn btn-primary" style="float: right;" onclick="showHideSection('addFormSection')">
						<i class="ti-plus"></i> Add New
					</button>
				</div>
				<!-- /.box-header -->
				<form action="<?php echo base_url('admin/PaymentController/update') ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<input type="hidden" name="pid" id="pid" class="form-control" required>
					<div class="box-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label"> Name:</label>
									<input type="text" name="payment_name" id="payment_name1" class="form-control" placeholder="Payment Method Name" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
                                    <label class="form-label">Payment Type:</label>
										<!-- <select name="method_type" id="method_type1" required class="form-select">
											<option value="">Select Type</option>
											<option value="bank">Bank</option>
											<option value="crypto">Cryptocurrency</option>
										</select> -->
                                        <input type="text" name="method_type" id="method_type1" class="form-control" placeholder="Method Type" readonly required>
								</div>
							</div>
						</div>
                        <div class="row" id="updateBankTypeMethod" style="display: none;">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Bank Name:</label>
									<input type="text" name="bank_name" id="bank_name1" class="form-control" placeholder="Bank Name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Account Holder Name:</label>
									<input type="text" name="account_holder_name" id="account_holder_name1" class="form-control" placeholder="Account Holder Name">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">IFSC Code:</label>
									<input type="text" name="ifsc_code" id="ifsc_code1" class="form-control" placeholder="IFSC Code">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Account_no:</label>
									<input type="text" name="account_no" id="account_no1" class="form-control" placeholder="Account_no">
								</div>
							</div>
                        </div>
                        <div class="row" id="updateCryptoTypeMethod" style="display: none;">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Wallet Address:</label>
									<input type="text" name="wallet_address" id="wallet_address1" class="form-control" placeholder="Wallet Address">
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
							<i class="ti-save-alt"></i> Update
						</button>
					</div>
				</form>
			</div>
			<!-- /.box -->
			<div class="box">
				<div class="box-header with-border">
					<h3 class="box-title"> Payment Method List</h3>
					<?php $this->load->view('admin/inc/alert') ?>
					<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLivModal" style="float: right;"><i data-feather="plus"></i></button> -->
				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<div class="table-responsive">
						<table id="example1" class="table table-bordered table-striped" style="width:100%">
							<thead class="bg-primary">
								<tr>
									<th>S.No.</th>
									<th style="display: none;">Id</th>
									<th>Name</th>
									<th>Type</th>
									<th>Account Details</th>
									<th>Status</th>
									<th>Action</th>
									<th style="display: none;">Bank Name</th>
									<th style="display: none;">Accout Holder Name</th>
									<th style="display: none;">IFSC Code</th>
									<th style="display: none;">Account No</th>
									<th style="display: none;">Wallet Address</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($list as $key => $value) {
									$status = $value['status'];
                                    $accountDetails = '';
                                    if ($value['type'] == 'bank'){
                                        $accountDetails .= 'Bank Name : '.$value['bank_name'].'<br>';
                                        $accountDetails .= 'Account Holder Name : '.$value['account_holder_name'].'<br>';
                                        $accountDetails .= 'IFSC Code : '.$value['ifsc_code'].'<br>';
                                        $accountDetails .= 'Account No : '.$value['account_no'];
                                    }else{
                                        $accountDetails .= 'Wallet Address : '.$value['wallet_address'].'<br>';
                                    }
								?>
									<tr>
										<td><?php echo $key + 1 ?></td>
										<td style="display: none;"><?php echo $value['id'] ?></td>
										<td><?php echo $value['name'] ?></td>
										<td><?php echo $value['type'] ?></td>
										<td><?php echo $accountDetails ?></td>
										<td>
											<button type="button" id="statusSwitch<?php echo $value['id'] ?>" class="btn btn-toggle <?php echo $status == 'Active' ? 'active' : '' ?>" data-bs-toggle="button" aria-pressed="false" autocomplete="off" onclick="changeStatus(<?php echo $value['id'] ?>,'<?php echo $status; ?>')">
												<div class="handle"></div>
											</button>
										</td>
										<td>
											<div style="margin-bottom: 10px;"><a href="javascript:void(0)" onclick="openUpdateForm(this)" class="edit_btn"><i class="fa fa-pencil"></i></a></div>
											<div><a href="<?php echo base_url('admin/PaymentController/delete/') . $value['id'] ?>" onclick="return confirmDelete();" class="delete_btn"><i class="fa fa-trash"></i></a></div>
										</td>
										<td style="display: none;"><?php echo $value['bank_name'] ?></td>
										<td style="display: none;"><?php echo $value['account_holder_name'] ?></td>
										<td style="display: none;"><?php echo $value['ifsc_code'] ?></td>
										<td style="display: none;"><?php echo $value['account_no'] ?></td>
										<td style="display: none;"><?php echo $value['wallet_address'] ?></td>
									</tr>
								<?php
								}
								?>
							</tbody>
							<!-- <tfoot>
							<tr>
								<th>Name</th>
								<th>Position</th>
								<th>Office</th>
								<th>Age</th>
								<th>Start date</th>
								<th>Salary</th>
							</tr>
						</tfoot> -->
						</table>
					</div>
				</div>
				<!-- /.box-body -->
			</div>
			<!-- /.box -->
		</section>
		<!-- /.content -->
	</div>
</div>
<!-- /.content-wrapper -->

<!-- /.modal -->
<?php $this->load->view('admin/inc/footer.php') ?>

</div>
<!-- ./wrapper -->

<?php $this->load->view('admin/inc/footer_links.php') ?>


</body>

</html>
<script type="text/javascript">
	function changeStatus(id, status) {
		var csrfName = $('meta[name="csrf-token-name"]').attr('content');
		var csrfHash = $('meta[name="csrf-token-hash"]').attr('content');
		updated = status == 'Active' ? 'Inactive' : 'Active';
		// console.log(id,status,updated);
		var confirmation = confirm('Are you sure you want to change the status?');
		if (confirmation) {
			$.ajax({
				url: '<?php echo base_url() ?>admin/PaymentController/updateStatus',
				type: 'POST',
				data: {
					id: id,
					status: updated,
					[csrfName]: csrfHash
				},
				success: function(response) {
					console.log('Status updated successfully');
				},
				error: function() {
					console.log('Error updating status');
				}
			});
		} else {
			var toggleSwitch = document.getElementById('statusSwitch' + id);
			// console.log(toggleSwitch);
			if (status == 'Active') {
				$('#statusSwitch' + id).addClass('active');
			} else {
				$('#statusSwitch' + id).removeClass('active');
			}
		}
	}

	function showHideSection(section) {
		$('#updateFormSection').css('display', 'none');
		$('#addFormSection').css('display', 'none');
		$('#' + section).css('display', 'block');
		$('html, body').animate({
			scrollTop: 0
		}, 800);
	}

	function openUpdateForm(data) {
        var row = data.parentNode.parentNode.parentNode;
		// console.log(row);
        var id = row.cells[1].innerText;
        var payment_name = row.cells[2].innerText;
        var method_type = row.cells[3].innerText;
        var bank_name = row.cells[7].innerText;
        var account_holder_name = row.cells[8].innerText;
        var ifsc_code = row.cells[9].innerText;
        var account_no = row.cells[10].innerText;
        var wallet_address = row.cells[11].innerText;
		$('#pid').val(id);
		$('#payment_name1').val(payment_name);
		$('#method_type1').val(method_type);
		$('#bank_name1').val(bank_name);
		$('#account_holder_name1').val(account_holder_name);
		$('#ifsc_code1').val(ifsc_code);
		$('#account_no1').val(account_no);
		$('#wallet_address1').val(wallet_address);
        if(method_type == 'bank'){
            $('#updateBankTypeMethod').css('display', 'block');
            $('#updateCryptoTypeMethod').css('display', 'none');
        }else{
            $('#updateCryptoTypeMethod').css('display', 'block');
            $('#updateBankTypeMethod').css('display', 'none');
        }
		showHideSection('updateFormSection');
	}
    function showAddAccountDetailsForm(){
        var type = $('#method_type').val();
        if(type == ''){
            alert('Please select a type');
            $('#addBankTypeMethod').css('display', 'none');
            $('#addCryptoTypeMethod').css('display', 'none');
            return;
        }
        if(type == 'bank'){
            $('#addBankTypeMethod').css('display', 'block');
            $('#addCryptoTypeMethod').css('display', 'none');
        }else{
            $('#addCryptoTypeMethod').css('display', 'block');
            $('#addBankTypeMethod').css('display', 'none');
        }
    }
</script>