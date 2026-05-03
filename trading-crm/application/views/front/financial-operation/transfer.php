<?php $this->load->view('front/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->

<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="box">
				<div class="box-header with-border">
					<h4 class="box-title">Transfer</h4>
					<?php $this->load->view('front/inc/alert') ?>
				</div>
				<!-- /.box-header -->
				<form action="<?php echo base_url('UserController/addTransfer') ?>" method="post" enctype="multipart/form-data" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" id="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="box-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">From account <span class="text-danger">*</span></label>
									<select id="from_account" name="from_account" class="form-select">
										<?php foreach ($user_list as $type => $accounts): ?>
											<option value="">Select From Account</option>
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
									<label class="form-label">To account <span class="text-danger">*</span></label>
									<select id="to_account" name="to_account" class="form-select">
										<option value="">Select To Account</option>
										<?php foreach ($user_list as $type => $accounts): ?>
											<optgroup label="<?php echo $type; ?>">
												<?php foreach ($accounts as $account): ?>
													<option value="<?php echo $account; ?>">
														<?php echo $account; ?>
													</option>
												<?php endforeach; ?>
											</optgroup>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
							<div class="col-md-12" id="accountDetailsSection"></div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Enter Amount($) <span class="text-danger">*</span></label>
									<input type="text" name="transfer_amount" id="transfer_amount" class="form-control" placeholder="Amount want to transfer" oninput="validateNumber()" required data-validation-required-message="This field is required">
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
							<i class="ti-save-alt"></i> Transfer
						</button>
					</div>
				</form>
			</div>
			<!-- /.box -->
			<div class="box">
				<div class="box-header with-border">
					<h3 class="box-title">Transfer List</h3>
				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<div class="table-responsive">
						<table id="example1" class="table table-bordered table-striped" style="width:100%">
							<thead class="bg-primary">
								<tr>
									<th>S.No.</th>
									<th>From Account</th>
									<th>To Account</th>
									<th>Amount</th>
									<th>Date</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($transfer_list as $key => $value) {
								?>
									<tr>
										<td><?php echo $key + 1 ?></td>
										<td><?php echo $value['from_account'] ?></td>
										<td><?php echo $value['to_account'] ?></td>
										<td><?php echo $value['transfer_amount'] ?></td>
										<td><?php echo date('D, d M Y', strtotime($value['date'])) ?></td>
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


</body>

</html>
<script>
	var availableBalance = 0;

	function copyToCliopboard(id) {
		const textToCopy = document.getElementById(id).textContent;
		navigator.clipboard.writeText(textToCopy).then(function() {
			alert('Text copied to clipboard!');
		}).catch(function(error) {
			alert('Failed to copy text: ' + error);
		});
	}
	$(document).ready(function() {
		getBalance();
	});
	$('#from_account').on('change', function() {
		getBalance();
	});

	function getBalance() {
		var csrf_token = $('#csrf_token').val();
		var selectedAccount = $('#from_account').val();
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
		var input = document.getElementById('transfer_amount');
		var max = availableBalance; // Set your maximum value here
		var value = parseInt(input.value);

		if (value > max) {
			input.value = max; // Set the value to max if it exceeds
		} else if (isNaN(value) || value < 0) {
			input.value = ''; // Clear the input if not a valid number
		}
	}
    function disableOptions(fromSelect, toSelect) {
        var selectedValue = $(fromSelect).val();

        // Enable all options in the other dropdown
        $(toSelect).find('option').prop('disabled', false);

        // Disable the selected option in the other dropdown
        if (selectedValue) {
            $(toSelect).find('option[value="' + selectedValue + '"]').prop('disabled', true);
        }
    }

    // Event listeners for both dropdowns
    $('#from_account').on('change', function() {
        disableOptions(this, '#to_account');
    });

    $('#to_account').on('change', function() {
        disableOptions(this, '#from_account');
    });
</script>