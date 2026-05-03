<?php $this->load->view('admin/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="box">
				<div class="box-header with-border">
					<h3 class="box-title">Deposit List</h3>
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
									<th>Name</th>
									<th>MT5Account</th>
									<th>Payment Method</th>
									<th>Amount</th>
									<th>Proof</th>
									<th>Created At</th>
									<th>Confirmed At</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($deposit_list as $key => $value) {
									$status = $value['status'];
								?>
									<tr>
										<td><?php echo $key + 1 ?></td>
										<td><?php echo $value['fname'].' '.$value['lname'] ?></td>
										<td><?php echo $value['MT5Account'] ?></td>
										<td><?php echo $value['name'] ?></td>
										<td><?php echo $value['deposit_amount'] ?></td>
										<td><a href="javascript:void(0)" onclick="showImageModal('<?php echo $value['image'] ?>')"><img src="<?php echo base_url('uploads/deposit/').$value['image'] ?>" style="width: 100px;" /></a></td>
										<td><?php echo date('D, d M Y' , strtotime($value['created_at'])) ?></td>
										<td><?php echo $status == 'Pending' ? '' : date('D, d M Y' , strtotime($value['confirm_at'])) ?></td>
										<td>
											<?php
											if ($status == 'Pending') {
												?>
											<button type="button" id="statusSwitch<?php echo $value['id'] ?>" class="btn btn-toggle" data-bs-toggle="button" aria-pressed="false" autocomplete="off" onclick="changeStatus(<?php echo $value['id'] ?>,'<?php echo $status; ?>')">
												<div class="handle"></div>
											</button>
												<?php
											}else{
												?>
												<img src="<?php echo base_url('assets/admin/img/icons/verified.png') ?>" style="width: 30px;" />
												<?php
											}
											?>
										</td>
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
<script type="text/javascript">
	function changeStatus(id, status) {
		var csrfName = $('meta[name="csrf-token-name"]').attr('content');
		var csrfHash = $('meta[name="csrf-token-hash"]').attr('content');
		updated = status == 'Pending' ? 'Approved' : 'Pending';
		// console.log(id,status,updated);
		var confirmation = confirm('Are you sure you want to change the status?');
		if (confirmation) {
			$.ajax({
				url: '<?php echo base_url() ?>admin/DepositController/updateStatus',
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
	

function showImageModal(image){
	$('#modalImageSection').html(`<img src="<?php echo base_url('uploads/deposit/') ?>${image}" style="width:100%" />`);
	$('#imageModal').modal('show');
}
</script>