<?php $this->load->view('admin/inc/header.php') ?>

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
    .dark-skin .form-control, .dark-skin .form-select {
  background-color: #f7f7f8;
  color: #000;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">IB Configuration</h3>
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
                                <a class="nav-link <?= $key == 0 ? 'active' : '' ?>" id="<?php echo $group_name ?>-tab" data-bs-toggle="tab" href="#<?php echo $group_name ?>" role="tab" aria-controls="<?php echo $group_name ?>" aria-selected="true"><?php echo $group['allias_name'] ?></a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>

                    <div class="tab-content" id="myTabContent">
                        <?php
                        $count = 0;
                        foreach ($commission_list as $allias_name => $group){
                            $count++;
                        ?>
                            <div class="tab-pane <?= $count == 1 ? 'show active' : 'fade' ?>" id="<?php echo $allias_name ?>" role="tabpanel" aria-labelledby="<?php echo $allias_name ?>-tab">
                                <table class="table table-bordered">
                                    <thead class="table-dark">
                                        <tr>
                                            <th scope="col">SLNO</th>
                                            <th scope="col">Level</th>
                                            <th scope="col">Level Bonus/Lot</th>
                                            <th scope="col">Deposit Commission(%)/dollar</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $count = 0;
                                        foreach ($commission_list[$allias_name] as $key => $commission){
                                            $count++;
                                            ?>
                                            <tr data-id="<?= $commission['id'] ?>" data-level="<?= $commission['level'] ?>" data-group_id="<?= $commission['group_id'] ?>">
                                                <td data-column="slno"><?= $count ?></td>
                                                <td data-column="level"><?= $commission['level'] ?></td>
                                                <td class="editable" data-column="commission"><?= $commission['commission'] ?></td>
                                                <td class="editable" data-column="deposit_commission"><?= $commission['deposit_commission'] ?></td>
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

<!-- /.modal -->
<?php $this->load->view('admin/inc/footer.php') ?>

</div>
<!-- ./wrapper -->

<?php $this->load->view('admin/inc/footer_links.php') ?>


</body>

</html>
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
            var updatedData = {};

            // Collect updated values from both editable columns
            $row.find('.editable.editing').each(function() {
                var columnName = $(this).data('column');
                var newValue = $(this).find('input').val();
                updatedData[columnName] = newValue; // Add new value to the object
            });

            // Hide Save and Cancel buttons, show Edit button
            $row.find('.action-buttons').hide();
            $row.find('.edit-btn').show();
            // console.log(id,level,group_id,updatedData['commission'],updatedData['direct_commission']);return;

            // Hide Save and Cancel buttons, show Edit button
            $row.find('.action-buttons').hide();
            $row.find('.edit-btn').show();


            // Send updated data to server via AJAX
            $.ajax({
                url: '<?php echo base_url('admin/update-commission') ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id,
                    level: level,
                    group_id: group_id,
                    commission: updatedData['commission'],
                    deposit_commission: updatedData['deposit_commission'],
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
</script>