<?php include_once 'inc/header.php' ?>
<style>
	.card-texture {
		background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRK0SDMmHTtZR79DYT50Qx4KHh5noMDHfKUKA&s');
		/* Add your texture image URL here */
		background-size: cover;
		background-position: center;
		color: white;
		/* Ensure text is visible */
	}
	

	.card-overlay {
		background-color: rgba(0, 0, 0, 0.5);
		/* Optional: Add an overlay for better readability */
		padding: 0px;
		border-radius: 10px;
	}
	.card-body {
  padding: 5px;
}
.card-footer {
	padding: 10px 2px;
	text-align: right;
}
.card_icons{
	float: left;
  padding: 7px 12px;
  border-radius: 7px;
  margin-right: 7px;
  background: #06D001;
  color: #fff;
  font-size: 25px;
  margin-top: -12px;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="row">
				<div class="col-xxl-3 col-xl-3  col-lg-6 col-12">
					<div class="card card-texture">
						<div class="card-overlay">
							<div class="card-body">
								<span class="card_icons"><i class="fa fa-user"></i></span>
								<h5 class="card-title">New Clients Today</h5>
								<p style="text-align: right;margin-right: 10px;"><?php echo $dashboardData['clint_counts']->today_count ?></p>
							</div>
							<div class="card-footer">
								<a href="<?php echo base_url('admin/client-list') ?>">All Clients(<?php echo $dashboardData['clint_counts']->total_count ?>)</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xxl-3 col-xl-3  col-lg-6 col-12">
					<div class="card card-texture">
						<div class="card-overlay">
							<div class="card-body">
								<span class="card_icons"><i class="fa fa-usd"></i></span>
								<h5 class="card-title">Today's Deposit</h5>
								<p style="text-align: right;margin-right: 10px;">$<?php echo $dashboardData['deposit_sum']->total_deposit ?></p>
							</div>
							<div class="card-footer">
								<a href="<?= base_url('admin/pending-deposit-list') ?>">Pending Requests(<?php echo $dashboardData['deposit_sum']->pending_count ?>)</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xxl-3 col-xl-3  col-lg-6 col-12">
					<div class="card card-texture">
						<div class="card-overlay">
							<div class="card-body">
								<span class="card_icons"><i class="fa fa-location-arrow"></i></span>
								<h5 class="card-title">Today's Withdrawal</h5>
								<p style="text-align: right;margin-right: 10px;">$<?php echo $dashboardData['withdraw_sum']->total_withdraw ?></p>
							</div>
							<div class="card-footer">
								<a href="<?= base_url('admin/pending-withdraw-list') ?>">Pending Requests(<?php echo $dashboardData['withdraw_sum']->pending_count ?>)</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xxl-3 col-xl-3  col-lg-6 col-12">
					<div class="card card-texture">
						<div class="card-overlay">
							<div class="card-body">
								<span class="card_icons"><i class="fa fa-exchange"></i></span>
								<h5 class="card-title">Today's Transactions</h5>
								<p style="text-align: right;margin-right: 10px;"><?php echo $dashboardData['transaction_counts']->total_today_count ?></p>
							</div>
							<div class="card-footer">
								<a href="<?= base_url('admin/transaction-list') ?>">All Transactions(<?php echo $dashboardData['transaction_counts']->grand_total_count ?>)</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- /.content -->
	</div>
</div>
<!-- /.content-wrapper -->
<?php include_once 'inc/footer.php' ?>

</div>
<!-- ./wrapper -->




<?php include_once 'inc/footer_links.php' ?>


</body>

</html>