<?php $this->load->view('admin/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="box" id="updateFormSection" style="display: none;">
				<div class="box-header with-border">
					<h4 class="box-title">Update Group
					</h4>
					<button type="button" class="btn btn-primary" style="float: right;" onclick="showHideSection('addFormSection')">
						<i class="ti-plus"></i> Add New
					</button>
				</div>
				<!-- /.box-header -->
				<form action="<?php echo base_url('admin/GroupController/update') ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<input type="hidden" name="gid" id="gid" class="form-control" required>
					<div class="box-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
                                <label class="form-label">Group Name:</label>
										<select name="group_name" id="group_name1" required class="form-select">
											<option value="">Select Group</option>
											<?php
											foreach($mt5groups as $mt5group){
												?>
												<option value="<?php echo $mt5group ?>"><?php echo $mt5group ?></option>
												<?php
											}
											?>
										</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Allias Name:</label>
									<input type="text" name="allias_name" id="allias_name1" class="form-control" placeholder="Allias Name" required>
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
			<div class="box" id="addFormSection">
				<div class="box-header with-border">
					<h4 class="box-title">Add New Group</h4>
				</div>
				<!-- /.box-header -->
				<form action="<?php echo base_url('admin/GroupController/add') ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="box-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
                                    <label class="form-label">Group Name:</label>
										<select name="group_name" id="group_name" required class="form-select">
											<option value="">Select Group</option>
											<?php
											foreach($mt5groups as $mt5group){
												?>
												<option value="<?php echo $mt5group ?>"><?php echo $mt5group ?></option>
												<?php
											}
											?>
										</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Allias Name:</label>
									<input type="text" name="allias_name" id="allias_name" class="form-control" placeholder="Allias Name" required>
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
			<div class="box">
				<div class="box-header with-border">
					<h3 class="box-title">Group List</h3>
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
									<th>Allias Name</th>
									<th>Referral</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($list as $key => $value) {
									$status = $value['status'];
									$isReferral = $value['is_referral'];
								?>
									<tr>
										<td><?php echo $key + 1 ?></td>
										<td style="display: none;"><?php echo $value['id'] ?></td>
										<td><?php echo $value['group_name'] ?></td>
										<td><?php echo $value['allias_name'] ?></td>
										<td>
											<button type="button" id="statusSwitch<?php echo $value['id'] ?>" class="btn btn-toggle <?php echo $status == 'Active' ? 'active' : '' ?>" data-bs-toggle="button" aria-pressed="false" autocomplete="off" onclick="changeStatus(<?php echo $value['id'] ?>,'<?php echo $status; ?>')">
												<div class="handle"></div>
											</button>
										</td>
										<td>
											<button type="button" id="referralStatusSwitch<?php echo $value['id'] ?>" class="btn btn-toggle <?php echo $isReferral == 'Active' ? 'active' : '' ?>" data-bs-toggle="button" aria-pressed="false" autocomplete="off" onclick="changeReferral(<?php echo $value['id'] ?>,'<?php echo $isReferral; ?>')">
												<div class="handle"></div>
											</button>
										</td>
										<td>
											<a href="javascript:void(0)" onclick="openUpdateForm(this)" class="edit_btn"><i class="fa fa-pencil"></i></a>
											<a href="<?php echo base_url('admin/GroupController/delete/') . $value['id'] ?>" onclick="return confirmDelete();" class="delete_btn"><i class="fa fa-trash"></i></a>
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


</body>

</html>
<script type="text/javascript">
    var input = document.getElementById('allias_name');

    // Listen for input event to transform text to uppercase
    input.addEventListener('input', function () {
        this.value = this.value.toUpperCase();
    });
    var input = document.getElementById('allias_name1');

    // Listen for input event to transform text to uppercase
    input.addEventListener('input', function () {
        this.value = this.value.toUpperCase();
    });
	function changeStatus(id, status) {
		var csrfName = $('meta[name="csrf-token-name"]').attr('content');
		var csrfHash = $('meta[name="csrf-token-hash"]').attr('content');
		updated = status == 'Active' ? 'Inactive' : 'Active';
		// console.log(id,status,updated);
		var confirmation = confirm('Are you sure you want to change the status?');
		if (confirmation) {
			$.ajax({
				url: '<?php echo base_url() ?>admin/GroupController/updateStatus',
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
	function changeReferral(id, status) {
		var csrfName = $('meta[name="csrf-token-name"]').attr('content');
		var csrfHash = $('meta[name="csrf-token-hash"]').attr('content');
		updated = status == 'Active' ? 'Inactive' : 'Active';
		// console.log(id,status,updated);
		var confirmation = confirm('Are you sure you want to change the referral status?');
		if (confirmation) {
			$.ajax({
				url: '<?php echo base_url() ?>admin/GroupController/changeReferral',
				type: 'POST',
				data: {
					id: id,
					status: updated,
					[csrfName]: csrfHash
				},
				success: function(response) {
					console.log('Referral status updated successfully');
				},
				error: function() {
					console.log('Error updating status');
				}
			});
		} else {
			var toggleSwitch = document.getElementById('referralStatusSwitch' + id);
			// console.log(toggleSwitch);
			if (status == 'Active') {
				$('#referralStatusSwitch' + id).addClass('active');
			} else {
				$('#referralStatusSwitch' + id).removeClass('active');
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
        var row = data.parentNode.parentNode;
        var id = row.cells[1].innerText;
        var group_name = row.cells[2].innerText;
        var allias_name = row.cells[3].innerText;
		$('#allias_name1').val(allias_name);
		$('#group_name1').val(group_name);
		$('#gid').val(id);
		showHideSection('updateFormSection');
	}
</script>