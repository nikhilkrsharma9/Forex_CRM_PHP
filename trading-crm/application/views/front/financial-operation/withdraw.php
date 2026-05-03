<?php $this->load->view('front/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->

<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="box">
				<div class="box-header with-border">
					<h4 class="box-title">Withdraw</h4>
					<?php $this->load->view('front/inc/alert') ?>
				</div>
				<!-- /.box-header -->
				<form action="<?php echo base_url('UserController/addWithdraw') ?>" method="post" enctype="multipart/form-data" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" id="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="box-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Select your account <span class="text-danger">*</span></label>
									<select id="account" name="account" class="form-select">
										<?php foreach ($user_list as $type => $accounts): ?>
											<optgroup label="<?php echo $type; ?>">
												<?php foreach ($accounts as $account): ?>
													<option value="<?php echo $account; ?>" <?= $MT5Account == $account ? 'selected' : '' ?>>
														<?php echo $account; ?>
													</option>
												<?php endforeach; ?>
											</optgroup>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Select Payment Method <span class="text-danger">*</span></label>
									<select id="payment_method" name="payment_method" class="form-select" required data-validation-required-message="This field is required">
										<option value="">Select Payment Method</option>
										<?php foreach ($paymethod as $key => $value): ?>
											<option value="<?php echo $value['id']; ?>"
												data-type="<?php echo $value['type']; ?>"
												data-bank_name="<?php echo $value['bank_name']; ?>"
												data-account_holder_name="<?php echo $value['account_holder_name']; ?>"
												data-ifsc_code="<?php echo $value['ifsc_code']; ?>"
												data-account_no="<?php echo $value['account_no']; ?>"
												data-wallet_address="<?php echo $value['wallet_address']; ?>"><?php echo $value['name']; ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
							<div class="col-md-12" id="accountDetailsSection"></div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Enter Amount($) <span class="text-danger">*</span></label>
									<input type="text" name="withdraw_amount" id="withdraw_amount" class="form-control" placeholder="Withdraw Amount" oninput="validateNumber()" required data-validation-required-message="This field is required">
									<span style="float: right;color: #06bc02;font-weight: bold;" id="balance"></span>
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
							<i class="ti-save-alt"></i> Withdraw
						</button>
					</div>
				</form>
			</div>
			<!-- /.box -->
			<div class="box">
				<div class="box-header with-border">
					<h3 class="box-title">Withdraw List</h3>
				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<div class="table-responsive">
						<table id="example1" class="table table-bordered table-striped" style="width:100%">
							<thead class="bg-primary">
								<tr>
									<th>S.No.</th>
									<th>Account</th>
									<th>Payment Method</th>
									<th>Amount</th>
									<th>Created At</th>
									<th>Confirmed At</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($withdraw_list as $key => $value) {
									$status = $value['status'];
								?>
									<tr>
										<td><?php echo $key + 1 ?></td>
										<td><?php echo $value['MT5Account'] ?></td>
										<td><?php echo $value['name'] ?></td>
										<td><?php echo $value['withdraw_amount'] ?></td>
										<td><?php echo date('D, d M Y', strtotime($value['created_at'])) ?></td>
										<td><?php echo $status == 'Pending' ? '' : date('D, d M Y', strtotime($value['approved_at'])) ?></td>
										<td><?php echo $status == 'Pending' ? '<span class="text-danger">' . $status . '</span>' : '<img src="' . base_url('assets/admin/img/icons/verified.png') . '" style="width: 30px;" />' ?></td>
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

<?php $this->load->view('front/inc/footer.php') ?>

</div>
<!-- ./wrapper -->

<?php $this->load->view('front/inc/footer_links.php') ?>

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

</body>

</html>
<script>
	var availableBalance = 0;
	document.getElementById('payment_method').addEventListener('change', function() {
		// Get the selected option
		const selectedOption = this.options[this.selectedIndex];

		// Fetch attributes using dataset or getAttribute
		const type = selectedOption.dataset.type;
		const bankName = selectedOption.dataset.bank_name;
		const account_holder_name = selectedOption.dataset.account_holder_name;
		const ifsc_code = selectedOption.dataset.ifsc_code;
		const accountNo = selectedOption.getAttribute('data-account_no');
		const wallet_address = selectedOption.getAttribute('data-wallet_address');

		// Display the attributes or handle them as needed
		if (type == 'bank') {
			document.getElementById('accountDetailsSection').innerHTML = `<div style="border: 1px solid #06bc02;padding: 3px 6px;margin-bottom: 7px;border-radius: 5px;box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important;">
        Bank Name: ${bankName}<br>
        Account Holder Name: ${account_holder_name}<br>
        IFSC Code: <span id="ifsc_code">${ifsc_code}</span> <span onclick="copyToCliopboard('ifsc_code')"><i class="fa fa-copy"></i></span><br>
        Account No: <span id="account_no">${accountNo}</span> <span onclick="copyToCliopboard('account_no')"><i class="fa fa-copy"></i></span>
    </div>`;
		} else if (type == 'crypto') {
			document.getElementById('accountDetailsSection').innerHTML = `<div style="border: 1px solid #06bc02;padding: 3px 6px;margin-bottom: 7px;border-radius: 5px;box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important;">
        Wallet Address : <span id="wallet_address">${wallet_address}</span> <span onclick="copyToCliopboard('wallet_address')"><i class="fa fa-copy"></i></span>
    </div>`;
		} else {
			document.getElementById('accountDetailsSection').innerHTML = ``;
		}
	});

	function copyToCliopboard(id) {
		const textToCopy = document.getElementById(id).textContent;
		navigator.clipboard.writeText(textToCopy).then(function() {
			alert('Text copied to clipboard!');
		}).catch(function(error) {
			alert('Failed to copy text: ' + error);
		});
	}
	$('#withdraw_amount').on('input', function() {
		const usd_amount = $('#withdraw_amount').val();
		const payment_method = $('#payment_method').find('option:selected').data('type');
		console.log(payment_method);
		if (payment_method == 'bank') {
			$('#amount_inr').html('Amount in INR : ' + usd_amount * 80);
		} else if (payment_method == 'crypto') {
			$('#amount_inr').html('');
		} else {
			alert('Please select a payment method');
			$('#amount_inr').html('');
			$('#withdraw_amount').val('');
		}
	});

	function showImageModal(image) {
		$('#modalImageSection').html(`<img src="<?php echo base_url('uploads/deposit/') ?>${image}" style="width:100%" />`);
		$('#imageModal').modal('show');
	}
	$(document).ready(function() {
		getBalance();
	});
	$('#account').on('change', function() {
		getBalance();
	});

	function getBalance() {
		var csrf_token = $('#csrf_token').val();
		var selectedAccount = $('#account').val();
		console.log(selectedAccount);
		$('#loader').show();
		$.ajax({
			url: '<?php echo base_url('UserController/getUserBalanceByAccount/') ?>', // Replace with your server URL
			type: 'POST',
			data: {
				selectedAccount: selectedAccount,
				'<?= $this->security->get_csrf_token_name(); ?>': csrf_token
			},
			dataType: 'json', // Expect JSON response
			success: function(response) {
				// console.log(response);
				$('#balance').html('Available Balance : ' + response);
				availableBalance = parseInt(response);
				$('#loader').hide();
			},
			error: function(xhr, status, error) {
				console.log(error);
			}
		});
	}

	function validateNumber() {
		var input = document.getElementById('withdraw_amount');
		var max = availableBalance; // Set your maximum value here
		var value = parseInt(input.value);

		if (value > max) {
			input.value = max; // Set the value to max if it exceeds
		} else if (isNaN(value) || value < 0) {
			input.value = ''; // Clear the input if not a valid number
		}
	}
</script>