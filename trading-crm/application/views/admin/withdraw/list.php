<?php $this->load->view('admin/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="box">
				<div class="box-header with-border">
					<h3 class="box-title">Withdraw List</h3>
					<?php $this->load->view('admin/inc/alert') ?>
				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<div class="table-responsive">
						<table id="example1" class="table table-bordered table-striped" style="width:100%">
							<thead class="bg-primary">
								<tr>
									<th>S.No.</th>
									<th>Name</th>
									<th>MT5Account</th>
									<th>Payment Method</th>
									<th>Payment Details</th>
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
										<td><?php echo $value['fname'].' '.$value['lname'] ?></td>
										<td><?php echo $value['MT5Account'] ?></td>
										<td><?php echo $value['name'] ?></td>
										<td style="white-space: nowrap;"><?php echo $accountDetails ?></td>
										<td><?php echo $value['withdraw_amount'] ?></td>
										<td><?php echo date('D, d M Y' , strtotime($value['created_at'])) ?></td>
										<td><?php echo $status == 'Pending' ? '' : date('D, d M Y' , strtotime($value['approved_at'])) ?></td>
										<td style="white-space: nowrap;">
											<?php
											if ($status == 'Pending') {
												?>
												<a href="javascript:void()" onclick="changeStatus('<?php echo $value['id'] ?>','<?php echo $value['status'] ?>','Approved')" class="approve_btn"><i class="fa fa-check"></i> Approve</a>
												<a href="javascript:void()" onclick="changeStatus('<?php echo $value['id'] ?>','<?php echo $value['status'] ?>','Rejected')" class="reject_btn"><i class="fa fa-times"></i> Reject</a>
												<?php
											}else{
												?>
												<span class="<?= $status == 'Rejected' ? 'text-danger' : 'text-success'  ?>" ><?php echo $value['status'] ?></span>
												<?php
											}
											?>
										</td>
									</tr>
								<?php
								}
								?>
							</tbody>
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
	function changeStatus(id, status,updated) {
		var csrfName = $('meta[name="csrf-token-name"]').attr('content');
		var csrfHash = $('meta[name="csrf-token-hash"]').attr('content');
		// updated = status == 'Pending' ? 'Approved' : 'Pending';
		// console.log(id,status,updated);
		var confirmation = confirm('Are you sure you want to change the status?');
		if (confirmation) {
			$.ajax({
				url: '<?php echo base_url() ?>admin/WithdrawController/updateStatus',
				type: 'POST',
				data: {
					id: id,
					status: updated,
					[csrfName]: csrfHash
				},
				success: function(response) {
					window.location.reload();
				},
				error: function() {
					console.log('Error updating status');
				}
			});
		}
	}
	

function showImageModal(image){
	$('#modalImageSection').html(`<img src="<?php echo base_url('uploads/deposit/') ?>${image}" style="width:100%" />`);
	$('#imageModal').modal('show');
}
</script>