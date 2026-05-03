<?php include_once 'inc/header.php' ?>
<style>
	.dark-skin .b-1:not([class*="border-"]) {
		border: 1px solid #06D001 !important;
	}

	.dash-card {
		/* background-image: linear-gradient(to right, #56ff09 , #f20808); */
		border: 1px solid #06D001 !important;
		box-shadow: 0 0 5px #06D001, 0 0 5px inset !important;
	}

	.dark-skin .text-fade {
		color: #06D001 !important;
	}

	.dark-skin .box {
		background-color: transparent;
	}

	.dash-card:after {
		position: absolute;
		content: "";
		top: 5px;
		left: 6px;
		width: 95%;
		height: 90%;
		border: 1px solid #06D001;
		box-shadow: 0 0 5px #06D001 inset;
		opacity: 0;
		transition: all 0.3s ease;
	}

	.dash-card:hover:after {
		opacity: 1;
	}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<div class="container-full">
		<!-- Main content -->
		<section class="content">
			<div class="row">
				<div class="col-xxl-3 col-xl-3  col-lg-6 col-12">
					<div class="box box-body p-15 pull-up b-1 dash-card">
						<div class="d-flex align-items-center p-0">
							<div class="text-center align-content-center rounded-3 bg-warning-light h-40 w-40 me-15">
								<i class="fa fa-dollar-sign" title="BTC"></i>
							</div>
							<div class="d-flex flex-column">
								<h5 class="mt-0 text-fade ">Available Balance </h5>
								<h3 class="m-0 fw-500" id="available_balance">$0</h3>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xxl-3 col-xl-3 col-lg-6 col-12">
					<div class="box box-body p-15 pull-up b-1 dash-card">
						<div class="d-flex align-items-center p-0">
							<div class="text-center align-content-center rounded-3 bg-info-light h-40 w-40 me-15">
								<i class="fa fa-users" title="LTC"></i>
							</div>
							<div class="d-flex flex-column">
								<h5 class="mt-0 text-fade ">Total MT5 Accounts</h5>
								<h3 class="m-0 fw-500" id="user_count">0</h3>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xxl-3 col-xl-3 col-lg-6 col-12">
					<div class="box box-body p-15 pull-up b-1 dash-card">
						<div class="d-flex align-items-center p-0">
							<div class="text-center align-content-center rounded-3 bg-success-light h-40 w-40 me-15">
								<i class="fa fa-bank" title="NEO"></i>
							</div>
							<div class="d-flex flex-column">
								<h5 class="mt-0 text-fade ">Total Deposit</h5>
								<h3 class="m-0 fw-500" id="total_deposit">$0</h3>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xxl-3 col-xl-3 col-lg-6 col-12">
					<div class="box box-body p-15 pull-up b-1 dash-card">
						<div class="d-flex align-items-center p-0 ">
							<div class="text-center align-content-center rounded-3 bg-primary-light h-40 w-40 me-15">
								<i class="fa fa-money" title="DASH"></i>
							</div>
							<div class="d-flex flex-column">
								<h5 class="mt-0 text-fade ">Total Withdrawal</h5>
								<h3 class="m-0 fw-500" id="total_withdraw">$0</h3>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div>
			<div class="col-12 mt-0">
					<div class="box overflow-hidden b-1">
						<div class="box-header with-border">
							<h4 class="box-title">Live</h4>
						</div>
						<!-- TradingView Widget BEGIN -->
						<div class="tradingview-widget-container">
							<script src="<?php echo base_url('assets/front/') ?>s3.tradingview.com/tv.js"></script>
							<script>
								new TradingView.widget({
									"width": "100%",
									"height": 550,
									"symbol": "BITSTAMP:EURUSD",
									"interval": "D",
									"timezone": "Etc/UTC",
									"theme": "dark",
									"style": "1",
									"locale": "en",
									"toolbar_bg": "#f1f3f6",
									"enable_publishing": false,
									"hide_side_toolbar": false,
									"allow_symbol_change": true,
									"show_popup_button": true,
									"details": true,
									"popup_width": "1000",
									"popup_height": "650",
									"container_id": "tradingview_0b60e"
								});
							</script>
						</div>
						<!-- TradingView Widget END -->
					</div>
				</div>

			</div>
				<div class="row">
				<div class="col-12">
			  <div class="box">
				<div class="box-header with-border">
				  <h4 class="box-title">Trade Details</h4>
				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<!-- Nav tabs -->
					<ul class="nav nav-tabs" role="tablist">
						<li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#openTrades" role="tab"><span><i class="fa fa-line-chart"></i> Open Trades</span></a> </li>
						<li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#closeTrades" role="tab"><span><i class="fa fa-bar-chart"></i> Close Trades</span></a> </li>
					</ul>
					<!-- Tab panes -->
					<div class="tab-content tabcontent-border">
						<div class="tab-pane active" id="openTrades" role="tabpanel">
							<div class="p-15">
							<div class="table-responsive">
								<table id="openTradesTable" class="table table-bordered table-striped" style="width:100%">
									<thead class="bg-accent-1">
										<tr>
											<th>Open Time</th>
											<th>Account No</th>
											<th>Symbol</th>
											<th>Open Price</th>
											<th>Buy/Sell</th>
											<th>Volume</th>
											<th>Profit/Loss</th>
										</tr>
									</thead>
									<tbody>
										
									</tbody>
								</table>
							</div>
							</div>
						</div>
						<div class="tab-pane" id="closeTrades" role="tabpanel">
							<div class="p-15">
							<div class="table-responsive">
								<table id="CloseTradesTable" class="table table-bordered table-striped" style="width:100%">
									<thead class="bg-accent-1">
										<tr>
											<th>Close Time</th>
											<th>Account No</th>
											<th>Symbol</th>
											<th>Close Price</th>
											<th>Open Price</th>
											<th>Buy/Sell</th>
											<th>Volume</th>
											<th>Profit/Loss</th>
										</tr>
									</thead>
									<tbody>
										
									</tbody>
								</table>
							</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /.box-body -->
			  </div>
			  <!-- /.box -->
			</div>
			<!-- /.col -->

					<div class="box">
						<div class="box-header with-border">
							<h3 class="box-title">Account List</h3>
						</div>
						<!-- /.box-header -->
						<div class="box-body">
							<div class="table-responsive">
								<table id="accounts" class="table table-bordered table-striped" style="width:100%">
									<thead class="bg-primary">
										<tr>
											<th>Account No</th>
											<th>Type</th>
											<th>Leaverage</th>
											<th>Balance</th>
											<th>Equity</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										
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
				</div>
		</section>
		<!-- /.content -->
	</div>
</div>
<!-- /.content-wrapper -->
<?php include_once 'inc/footer.php' ?>

</div>


<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" id="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
<!-- ./wrapper -->




<?php include_once 'inc/footer_links.php' ?>


</body>

</html>

<script type="text/javascript">
	$(document).ready(function() {
		getDashboardData();
		getAccounDetails();
		getOpenTrades();
		getCloseTrades();
	});

	function getDashboardData() {
		var csrf_token = $('#csrf_token').val();
		$.ajax({
			url: '<?php echo base_url('UserController/getDashboardData') ?>', // Replace with your server URL
			type: 'POST',
			data: {
				'<?= $this->security->get_csrf_token_name(); ?>': csrf_token
			},
			dataType: 'json', // Expect JSON response
			success: function(response) {
				var total_withdraw = response['total_withdraw'];
				if (total_withdraw == null){
					total_withdraw = 0;
				}
				var available_balance = response['available_balance'];
				if (available_balance == null){
					available_balance = 0;
				}
				var total_deposit = response['total_deposit'];
				if (total_deposit == null){
					total_deposit = 0;
				}
				$('#available_balance').html('$' + available_balance);
				$('#user_count').html(response['user_count']);
				$('#total_deposit').html('$' + total_deposit);
				$('#total_withdraw').html('$' + total_withdraw);
			},
			error: function(xhr, status, error) {
				console.log(error);
			}
		});
	}
	function getAccounDetails(){
		var csrf_token = $('#csrf_token').val();
		$.ajax({
			url: '<?php echo base_url('UserController/getAccounDetails') ?>', // Replace with your server URL
			type: 'POST',
			data: {
				'<?= $this->security->get_csrf_token_name(); ?>': csrf_token
			},
			dataType: 'json', // Expect JSON response
			success: function(response) {
				// console.log(response.userDeatils);
				var userDeatils = response.userDeatils;
				$.each(userDeatils, function(key, value) {
					// console.log(key, value.MT5Account);
					var newRow = `<tr>
                        <td> ${value.MT5Account} </td>
                        <td> ${value.account_details.allias_name} </td>
                        <td> ${value.account_details.name} </td>
                        <td> ${value.available_balance} </td>
                        <td> ${value.equity} </td>
                        <td>
												<div class="dropdown">
                                                    <button class="btn btn-sm btn-light border dropdown-toggle dropdown-toggle-nocaret" type="button" data-bs-toggle="dropdown">
                                                        <i class="ti-more"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="<?php echo base_url('deposit/') ?>${value.MT5Account}">Deposit</a></li>
                                                        <li><a class="dropdown-item" href="<?php echo base_url('withdraw/') ?>${value.MT5Account}">Withdraw</a></li>
                                                        <li><a class="dropdown-item" href="<?php echo base_url('transfer/') ?>${value.MT5Account}">Transfer</a></li>
                                                        <li><a class="dropdown-item" href="<?php echo base_url('setting/') ?>${value.MT5Account}">Setting</a></li>
                                                    </ul>
                                                </div>
												</td>
                     '</tr>`;
        			$('#accounts tbody').append(newRow);
				});
			},
			error: function(xhr, status, error) {
				console.log(error);
			}
		});
	}
	function getOpenTrades(){
		var csrf_token = $('#csrf_token').val();
		$.ajax({
			url: '<?php echo base_url('UserController/getOpenTrades') ?>', // Replace with your server URL
			type: 'POST',
			data: {
				'<?= $this->security->get_csrf_token_name(); ?>': csrf_token
			},
			dataType: 'json', // Expect JSON response
			success: function(response) {
				var openList = response.openTrades;
				console.log(openTrades);
				$.each(openList, function(key, value) {
					var closedTime = value.Open_Time1;
					const date = new Date(closedTime);
					const options = { timeZone: 'Asia/Kolkata', hour12: true, year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', second: '2-digit' };
					let istTime = date.toLocaleString('en-IN', options);
					istTime = istTime.replace('am', 'AM').replace('pm', 'PM');
					var trades = `<tr>
                        <td> ${istTime} </td>
                        <td> ${value.MT5Account} </td>
                        <td> ${value.Symbol} </td>
                        <td> ${value.Open_Price} </td>
                        <td> Buy </td>
                        <td> ${value.Lot} </td>
                        <td> ${value.Profit} </td>
                     '</tr>`;
        			$('#openTradesTable tbody').append(trades);
				});
			},
			error: function(xhr, status, error) {
				console.log(error);
			}
		});
	}
	function getCloseTrades(){
		var csrf_token = $('#csrf_token').val();
		$.ajax({
			url: '<?php echo base_url('UserController/getCloseTrades') ?>', // Replace with your server URL
			type: 'POST',
			data: {
				'<?= $this->security->get_csrf_token_name(); ?>': csrf_token
			},
			dataType: 'json', // Expect JSON response
			success: function(response) {
				var closedList = response.closeTrades;
				$.each(closedList, function(key, value) {
					var closedTime = value.Close_Time1;
					const date = new Date(closedTime);
					const options = { timeZone: 'Asia/Kolkata', hour12: true, year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', second: '2-digit' };
					let istTime = date.toLocaleString('en-IN', options);
					istTime = istTime.replace('am', 'AM').replace('pm', 'PM');
					var profit = response.profit;
					var profitCellCls = 'text-success';
					if (profit < 0){
						profitCellCls = 'text-danger';
					}
					var trades = `<tr>
                        <td> ${istTime} </td>
                        <td> ${value.MT5Account} </td>
                        <td> ${value.Symbol} </td>
                        <td> ${value.Close_Price} </td>
                        <td> ${value.Open_Price} </td>
                        <td class="text-success"> Buy </td>
                        <td> ${value.Lot} </td>
                        <td class="${profitCellCls}"> ${value.Profit} </td>
                     '</tr>`;
        			$('#CloseTradesTable tbody').append(trades);
				});
			},
			error: function(xhr, status, error) {
				console.log(error);
			}
		});
	}
</script>