<?php $this->load->view('front/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->

<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="box">
				<div class="box-header with-border">
					<h4 class="box-title">Open New Account</h4>
					<?php $this->load->view('front/inc/alert') ?>
				</div>
				<!-- /.box-header -->
				<form action="<?php echo base_url('UserController/addNewAccount') ?>" method="post" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="box-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">First Name <span class="text-danger">*</span></label>
									<input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name" required data-validation-required-message="This field is required">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Last Name <span class="text-danger">*</span></label>
									<input type="text" name="last_name" id="last_name" class="form-control" placeholder="Last Name"  required data-validation-required-message="This field is required">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<h5>Leaverage <span class="text-danger">*</span></h5>
									<div class="controls">
										<select name="leaverage_id" id="leaverage_id" required class="form-select">
											<option value="">Select Leaverage</option>
											<?php
											foreach($leaverage_list as $list){
												?>
												<option value="<?php echo $list['id'] ?>"><?php echo $list['name'] ?></option>
												<?php
											}
											?>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<h5>Account Type <span class="text-danger">*</span></h5>
									<div class="controls">
										<select name="group_id" id="group_id" required class="form-select">
											<option value="">Select Account Type</option>
											<?php
											foreach($group_list as $group){
												?>
												<option value="<?php echo $group['id'] ?>"><?php echo $group['allias_name'] ?></option>
												<?php
											}
											?>
										</select>
									</div>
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
							<i class="ti-save-alt"></i> Create Account
						</button>
					</div>
				</form>
			</div>
			<!-- /.box -->
			<div class="box">
				<div class="box-header with-border">
					<h3 class="box-title">Account List</h3>
				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<div class="table-responsive">
						<table id="example1" class="table table-bordered table-striped" style="width:100%">
							<thead class="bg-primary">
								<tr>
									<th>S.No.</th>
									<th>Account No</th>
									<th>Type</th>
									<th>Leaverage</th>
									<th>Balance</th>
									<th>Equity</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($user_list as $key => $value) {
								?>
									<tr>
										<td><?php echo $key + 1 ?></td>
										<td><?php echo $value['MT5Account'] ?></td>
										<td><?php echo $value['account_details']['allias_name'] ?></td>
										<td><?php echo $value['account_details']['name'] ?></td>
										<td><?php echo $value['available_balance'] ?></td>
										<td><?php echo $value['equity'] ?></td>
										<td>
											<!-- <a href="#" class="green_action_btn"><i class="fa fa-arrow-right"></i>Deposite</a>
											<a href="#" class="green_action_btn"><i class="fa fa-arrow-right"></i>Transfer</a>
											<a href="#" class="green_action_btn"><i class="fa fa-arrow-right"></i>Withdraw</a>
											<a href="#" class="green_action_btn"><i class="fa fa-tools"></i>Settings</a> -->
											
											<div class="dropdown">
                                                    <button class="btn btn-sm btn-light border dropdown-toggle dropdown-toggle-nocaret" type="button" data-bs-toggle="dropdown">
                                                        <i class="ti-more"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="<?php echo base_url('deposit/').$value['MT5Account'] ?>">Deposit</a></li>
                                                        <li><a class="dropdown-item" href="<?php echo base_url('withdraw/').$value['MT5Account'] ?>">Withdraw</a></li>
                                                        <li><a class="dropdown-item" href="<?php echo base_url('transfer/').$value['MT5Account'] ?>">Transfer</a></li>
                                                        <li><a class="dropdown-item" href="<?php echo base_url('setting/').$value['MT5Account'] ?>">Setting</a></li>
                                                    </ul>
                                                </div>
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

<?php $this->load->view('front/inc/footer.php') ?>

</div>
<!-- ./wrapper -->

<?php $this->load->view('front/inc/footer_links.php') ?>


</body>

</html>