<?php $this->load->view('front/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->

<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="box">
				<div class="box-header with-border">
					<h4 class="box-title">Change Password</h4>
					<?php $this->load->view('front/inc/alert') ?>
				</div>
				<!-- /.box-header -->
				<form action="#" method="post" enctype="multipart/form-data" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" id="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="box-body">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label class="form-label"> Account No <span class="text-danger">*</span></label>
									<input type="text" name="account_no" id="account_no" class="form-control" placeholder="Account No" value="<?php echo $accountDetails['Mt5Account'] ?>" required readonly data-validation-required-message="This field is required">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label class="form-label"> Leaverage <span class="text-danger">*</span></label>
									<input type="text" name="leaverage" id="leaverage" class="form-control" placeholder="Leaverage" value="<?php echo $accountDetails['name'] ?>" required readonly data-validation-required-message="This field is required">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label class="form-label"> Master Password <span class="text-danger">*</span></label>
									<input type="text" name="Master_Pwd" id="Master_Pwd" class="form-control" placeholder="Master Password" value="<?php echo $accountDetails['Master_Pwd'] ?>" required readonly data-validation-required-message="This field is required">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label class="form-label"> Investor Password <span class="text-danger">*</span></label>
									<input type="text" name="Investor_Pwd" id="Investor_Pwd" class="form-control" placeholder="Investor Password" value="<?php echo $accountDetails['Investor_Pwd'] ?>" required readonly data-validation-required-message="This field is required">
								</div>
							</div>
						</div>
					</div>
					<!-- /.box-body -->
					<div class="box-footer">
						<button type="submit" class="btn btn-primary">
							<i class="ti-save-alt"></i> Update
						</button>
					</div>
				</form>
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