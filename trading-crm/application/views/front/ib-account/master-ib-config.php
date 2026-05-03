<?php $this->load->view('front/inc/header.php') ?>
<!-- Content Wrapper. Contains page content -->
<style>
    .editable {
        cursor: pointer;
    }

    /* .editing {
        background-color: #e9ecef;
    } */

    .action-buttons {
        display: none;
    }

    .dark-skin .form-control,
    .dark-skin .form-select {
        background-color: #f7f7f8;
        color: #000;
    }
</style>
<div class="content-wrapper">
    <div class="container-full">
        <!-- Main content -->
        <section class="content">
            <?php $this->load->view('front/inc/alert') ?>

            <!-- Master IB Account Section -->

            <?php
            if ($masterIbAccount) {
            ?>
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title">Master IB Account Details</h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <h5>Selected account</h5>
                                    <div class="controls">
                                        <select required class="form-select" disabled>
                                            <option value="<?php echo $masterIbAccount['MT5Account'] ?>"><?php echo $masterIbAccount['MT5Account'] ?></option>
                                        </select>
                                        <span>Rewards will be recieved in the selected account</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h3><i class="fa fa-check-circle" style="color: #06D001 !important;"></i> You are Master IB now. </h3>
                            </div>
                            <div class="col-md-12">
                                <p><i class="fa fa-handshake-o" style="color: #06D001 !important;"></i> Referral Link : <span id="referral_link"><?php echo base_url('register/') . $masterIbAccount['MT5Account'] ?></span> <a href="javascript:void(0)"><span onclick="copyToCliopboard('referral_link')"><i class="fa fa-copy"></i></span></a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.box -->
            <?php
            } else {
            ?>
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title">Create Master IB Account</h4>
                        <?php $this->load->view('front/inc/alert') ?>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h3><i class="fa fa-times-circle text-danger"></i> You are not IB. </h3>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <a href="<?= base_url('UserController/addNewMasterIBAccount') ?>"><button type="submit" class="btn btn-primary">
                                <i class="ti-save-alt"></i> Create An IB Account
                            </button></a>
                    </div>
                </div>
                <!-- /.box -->
            <?php
            }
            ?>
            <!-- Master IB Account Section -->


            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Master IB Commission Configuration</h3>
                    <?php $this->load->view('admin/inc/alert') ?>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <?php
                        foreach ($group_list as $key => $group) {
                            $group_name = str_replace(' ', '', $group['allias_name']);
                        ?>
                            <li class="nav-item flex-fill" role="presentation">
                                <a class="nav-link <?= $key == 0 ? 'active' : '' ?>" id="<?php echo $group_name ?>-tab" data-bs-toggle="tab" href="#<?php echo $group_name ?>" role="tab" aria-controls="<?php echo $group_name ?>" aria-selected="true"><?php echo $group['allias_name'] . '(<span class="text-bold-700 text-danger">Max-' . $group['commission'] . '</span>)' ?></a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>

                    <div class="tab-content" id="myTabContent">
                        <?php
                        $count = 0;
                        foreach ($commission_list as $allias_name => $group) {
                            $count++;
                        ?>
                            <div class="tab-pane <?= $count == 1 ? 'show active' : 'fade' ?>" id="<?php echo $allias_name ?>" role="tabpanel" aria-labelledby="<?php echo $allias_name ?>-tab">
                                <table class="table table-bordered" id="master_commission_table">
                                    <thead class="table-dark">
                                        <tr>
                                            <th scope="col">SLNO</th>
                                            <th scope="col">Level</th>
                                            <th scope="col">Level Bonus/Lot</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $count = 0;
                                        foreach ($commission_list[$allias_name] as $key => $commission) {
                                            // echo '<pre>';print_r($commission);
                                            $count++;
                                        ?>
                                            <tr data-id="<?= $commission['id'] ?>" data-level="<?= $commission['level'] ?>" data-group_id="<?= $commission['group_id'] ?>" data-max_commission="<?= $commission['max_commission'] ?>">
                                                <td data-column="slno"><?= $count ?></td>
                                                <td data-column="level"><?= $commission['level'] ?></td>
                                                <td class="editable" data-column="commission"><?= $commission['commission'] ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary save-btn action-buttons">Save</button>
                                                    <button class="btn btn-sm btn-secondary cancel-btn action-buttons">Cancel</button>
                                                    <button class="btn btn-sm btn-warning edit-btn">Edit</button>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php
                        }
                        ?>

                    </div>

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

<script>
    function copyToCliopboard(id) {
        const textToCopy = document.getElementById(id).textContent;
        navigator.clipboard.writeText(textToCopy).then(function() {
            alert('Referral Link copied successfully!');
        }).catch(function(error) {
            console.log('Failed to copy text: ' + error);
        });
    }
</script>

<script>
    $(document).ready(function() {
        let originalValues = {};

        // Start editing
        $('.edit-btn').on('click', function() {
            var $row = $(this).closest('tr');
            $row.find('.editable').each(function() {
                var columnName = $(this).data('column');
                var originalValue = $(this).text(); // Store original value
                originalValues[columnName] = originalValue; // Save original value in an object
                $(this).addClass('editing').html('<input type="text" class="form-control" value="' + originalValue + '">');
            });
            $row.find('.edit-btn').hide();
            $row.find('.action-buttons').show();
        });

        // Save the changes
        $('.save-btn').on('click', function() {
            var $row = $(this).closest('tr');
            var id = $row.data('id');
            var level = $row.data('level');
            var group_id = $row.data('group_id');
            var max_commission = $row.data('max_commission');
            var updatedData = {};

            // Collect updated values from both editable columns
            $row.find('.editable.editing').each(function() {
                var columnName = $(this).data('column');
                var newValue = $(this).find('input').val();
                updatedData[columnName] = newValue; // Add new value to the object
            });

            var updatedCommission = updatedData['commission'];
            const commissionValues = getColumnValues("master_commission_table", 2);
            var total = commissionValues.reduce((accumulator, currentValue) => accumulator + currentValue, 0);
            total = total + Number(updatedCommission);
            if(total > max_commission){
            alert("Maximum limit in this group is "+max_commission);
            return;
            }

            // Hide Save and Cancel buttons, show Edit button
            $row.find('.action-buttons').hide();
            $row.find('.edit-btn').show();
            // console.log(id,level,group_id,updatedData['commission'],updatedData['direct_commission']);return;

            // Hide Save and Cancel buttons, show Edit button
            $row.find('.action-buttons').hide();
            $row.find('.edit-btn').show();


            // Send updated data to server via AJAX
            $.ajax({
                url: '<?php echo base_url('update-user-master-commission') ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id,
                    level: level,
                    group_id: group_id,
                    commission: updatedData['commission'],
                    <?= $this->security->get_csrf_token_name(); ?>: '<?= $this->security->get_csrf_hash(); ?>' // CSRF token for security
                },
                success: function(response) {
                    if (response.status === 'success') {
                        $row.find('.editable.editing').each(function() {
                            var columnName = $(this).data('column');
                            $(this).removeClass('editing').text(updatedData[columnName]); // Set new value
                        });
                        // alert('Data updated successfully!');
                    } else {
                        alert('Error updating data!');
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error: ' + error);
                }
            });
        });

        // Cancel editing
        $('.cancel-btn').on('click', function() {
            var $row = $(this).closest('tr');
            $row.find('.editable.editing').each(function() {
                var columnName = $(this).data('column');
                $(this).removeClass('editing').text(originalValues[columnName]); // Revert to original value
            });
            $row.find('.action-buttons').hide();
            $row.find('.edit-btn').show();
        });
    });

    function getColumnValues(tableId, columnIndex) {
        const table = document.getElementById(tableId);
        const values = [];

        // Loop through each row, starting from 1 to skip the header
        for (let i = 1; i < table.rows.length; i++) {
            var cellValue = table.rows[i].cells[columnIndex].innerText;
            cellValue = cellValue !== null ? Number(cellValue) : 0;
            values.push(cellValue);
        }

        return values;
    }
</script>