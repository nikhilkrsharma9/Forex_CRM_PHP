<?php $this->load->view('admin/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="box">
				<div class="box-header with-border">
					<h3 class="box-title">Client List</h3>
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
									<th>Email</th>
									<th>Email Verification</th>
									<th>Date</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($clint_list as $key => $value) {
								?>
									<tr>
										<td><?php echo $key + 1 ?></td>
										<td> <?php echo $value['full_name'] ?> <a href="<?php echo base_url('admin/do-client-login/') . $value['id'] ?>" target="_blank"><i class="fa fa-sign-in" style="color: #06D001;"></i></a> <a href="javascript:void(0)" onclick="showClientInfo(<?php echo $value['id'] ?>)"><i class="fa fa-info-circle" style="color: #FFA800;"></i></a></td>
										<td><?php echo $value['email'] ?></td>
										<td><?= $value['isVerified'] == 0 ? '<span class="text-danger">Pending</span>' : '<span class="text-success">Verified</span>' ?></td>
										<td><?php echo date('D, d M Y', strtotime($value['date'])) ?></td>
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

<div class="modal" id="clientInfoModal">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">

			<!-- Modal Header -->
			<div class="modal-header">
				<h4 class="modal-title">Client Details</h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>

			<!-- Modal body -->
			<div class="modal-body" id="client_details">
				<div class="container">
					<div class="main-body">

						<div class="row gutters-sm">
							<div class="col-md-4 mb-3">
								<div class="card">
									<div class="card-body">
										<div class="d-flex flex-column align-items-center text-center">
											<img src="https://bootdey.com/img/Content/avatar/avatar7.png" alt="Admin" class="rounded-circle" width="150">
											<div class="mt-3" id="left_details">
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-8">
								<div class="card mb-3">
									<div class="card-body" id="right_details">
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>

				</body>

				</html>
				<script type="text/javascript">
					function changeStatus(id, status, updated) {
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


					function showClientInfo(user_id) {
						var csrfName = $('meta[name="csrf-token-name"]').attr('content');
						var csrfHash = $('meta[name="csrf-token-hash"]').attr('content');
							$.ajax({
								url: '<?php echo base_url() ?>admin/AdminController/getClientInfo',
								type: 'POST',
								dataType: 'json',
								data: {
									user_id: user_id,
									[csrfName]: csrfHash
								},
								success: function(response) {
									// console.log(response.personal_details.name);
									var left_details = `
												<h4>${response.personal_details.name}</h4>
												`;
									var right_details = `
												
										<div class="row">
											<div class="col-sm-3">
												<h6 class="mb-0">Full Name</h6>
											</div>
											<div class="col-sm-9 text-secondary">
												${response.personal_details.name}
											</div>
										</div>
										<hr>
										<div class="row">
											<div class="col-sm-3">
												<h6 class="mb-0">Email</h6>
											</div>
											<div class="col-sm-9 text-secondary">
												${response.personal_details.email}
											</div>
										</div>
										<hr>
										<div class="row">
											<div class="col-sm-3">
												<h6 class="mb-0">Phone</h6>
											</div>
											<div class="col-sm-9 text-secondary">
												${response.personal_details.contact_no}
											</div>
										</div>
										<hr>
										<div class="row">
											<div class="col-sm-3">
												<h6 class="mb-0">DOB</h6>
											</div>
											<div class="col-sm-9 text-secondary">
												${response.personal_details.dob}
											</div>
										</div>
												`;
								$('#right_details').html(right_details);
								$('#left_details').html(left_details);
								},
								error: function() {
									console.log('Error updating status');
								}
							});
						$('#clientInfoModal').modal('show');
					}
				</script>