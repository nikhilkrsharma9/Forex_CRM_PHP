<?php $this->load->view('admin/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="box">
                        <div class="box-header with-border">
                            <h4 class="box-title">Transaction History</h4>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item flex-fill"> <a class="nav-link active" data-bs-toggle="tab" href="#deposit" role="tab" aria-selected="true"><span><i class="fa fa-user-o"></i> Deposit</span></a> </li>
                                <li class="nav-item flex-fill"> <a class="nav-link" data-bs-toggle="tab" href="#withdraw" role="tab" aria-selected="false"><span><i class="fa fa-bank"></i> Withdraw</span></a> </li>
                                <li class="nav-item flex-fill"> <a class="nav-link" data-bs-toggle="tab" href="#transfer_in" role="tab" aria-selected="false"><span><i class="fa fa-bitcoin"></i> Transfer In</span></a> </li>
                                <li class="nav-item flex-fill"> <a class="nav-link" data-bs-toggle="tab" href="#transfer_out" role="tab" aria-selected="false"><span><i class="fa fa-bitcoin"></i> Transfer Out</span></a> </li>
                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content tabcontent-border">
                                <div class="tab-pane active" id="deposit" role="tabpanel">
                                    <div class="box">
                                        <!-- /.box-header -->
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-12">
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
                                                                        <td><?php echo $value['fname'] . ' ' . $value['lname'] ?></td>
                                                                        <td><?php echo $value['MT5Account'] ?></td>
                                                                        <td><?php echo $value['name'] ?></td>
                                                                        <td><?php echo $value['deposit_amount'] ?></td>
                                                                        <td><a href="javascript:void(0)" onclick="showImageModal('<?php echo $value['image'] ?>')"><img src="<?php echo base_url('uploads/deposit/') . $value['image'] ?>" style="width: 100px;" /></a></td>
                                                                        <td><?php echo date('D, d M Y', strtotime($value['created_at'])) ?></td>
                                                                        <td><?php echo $status == 'Pending' ? '' : date('D, d M Y', strtotime($value['confirm_at'])) ?></td>
                                                                        <td>
                                                                            <?php
                                                                            if ($status == 'Pending') {
                                                                            ?>
                                                                                <button type="button" id="statusSwitch<?php echo $value['id'] ?>" class="btn btn-toggle" data-bs-toggle="button" aria-pressed="false" autocomplete="off" onclick="changeStatus(<?php echo $value['id'] ?>,'<?php echo $status; ?>')">
                                                                                    <div class="handle"></div>
                                                                                </button>
                                                                            <?php
                                                                            } else {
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
                                                        </table>
                                                    </div>
                                                </div>
                                                <!-- /.col -->
                                            </div>
                                            <!-- /.row -->
                                        </div>
                                        <!-- /.box-body -->
                                    </div>
                                </div>
                                <div class="tab-pane" id="withdraw" role="tabpanel">
                                    <div class="box">
                                        <!-- /.box-header -->
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="table-responsive">
                                                        <table id="withdrawTable" class="table table-bordered table-striped" style="width:100%">
                                                            <thead class="bg-primary">
                                                                <tr>
                                                                    <!-- <th>S.No.</th> -->
                                                                    <th>Name</th>
                                                                    <th>MT5Account</th>
                                                                    <th>Payment Method</th>
                                                                    <th>Payment Details</th>
                                                                    <!-- <th>Amount</th>
                                                                    <th>Created At</th>
                                                                    <th>Confirmed At</th>
                                                                    <th>Status</th> -->
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                                <!-- /.col -->
                                            </div>
                                            <!-- /.row -->
                                        </div>
                                        <!-- /.box-body -->
                                    </div>
                                </div>
                                <div class="tab-pane" id="transfer_in" role="tabpanel">
                                    <div class="box">
                                        <!-- /.box-header -->
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-12">
                                                </div>
                                                <!-- /.col -->
                                            </div>
                                            <!-- /.row -->
                                        </div>
                                        <!-- /.box-body -->
                                    </div>
                                </div>
                                <div class="tab-pane" id="transfer_out" role="tabpanel">
                                    <div class="box">
                                        <!-- /.box-header -->
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-12">
                                                </div>
                                                <!-- /.col -->
                                            </div>
                                            <!-- /.row -->
                                        </div>
                                        <!-- /.box-body -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->
                    </div>

                </div>
            </div>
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

<script type="text/javascript">
        $(document).ready(function() {
            // Initialize DataTable
            $('#withdrawTable').DataTable({
                "ajax": {
                    "url": "<?= base_url('admin/AdminController/getAllWithdrawal'); ?>", // Call the controller method via AJAX
                    "type": "GET"
                },
                "columns": [
                    { "data": "id" },
                    { "data": "name" },
                    { "data": "type" },
                    { "data": "fname" }
                ]
            });
        });
    </script>