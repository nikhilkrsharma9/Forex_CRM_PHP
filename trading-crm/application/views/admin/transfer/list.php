<?php $this->load->view('admin/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="box">
				<div class="box-header with-border">
					<h3 class="box-title">Transfer List</h3>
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
										<td><?php echo date('D, d M Y' , strtotime($value['date'])) ?></td>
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