
<?php $__env->startSection('title', 'Users Management | ZIUCRM'); ?>
<?php $__env->startSection('content'); ?>
<!-- [ Main Content ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-0">User Management</h4>
                <p class="mb-0">Manage admin users and their roles</p>
            </div>
            <div class="col-md-4 text-end">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="ti ti-plus me-2"></i>Add New User
                </button>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="users-table" class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>
                                <td><?php echo e($user->name); ?></td>
                                <td><?php echo e($user->email); ?></td>
                                <td><?php echo e($user->contact_no); ?></td>
                                <td><span class="badge bg-<?php echo e($user->role === 'super_admin' ? 'danger' : ($user->role === 'admin' ? 'primary' : 'success')); ?>">
                                    <?php echo e(ucfirst(str_replace('_', ' ', $user->role))); ?>

                                </span></td>
                                <td><?php echo e($user->created_at->format('d M Y')); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-icon btn-info edit-user" 
                                            data-id="<?php echo e($user->id); ?>"
                                            data-name="<?php echo e($user->name); ?>"
                                            data-email="<?php echo e($user->email); ?>"
                                            data-contact_no="<?php echo e($user->contact_no); ?>"
                                            data-role="<?php echo e($user->role); ?>">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <?php if($user->id != session('admin_id')): ?>
                                    <button class="btn btn-sm btn-icon btn-danger delete-user" data-id="<?php echo e($user->id); ?>">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="addUserForm" method="POST" action="<?php echo e(route('admin.users.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="contact_no" required maxlength="10" pattern="[0-9]{10}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select" name="role" required>
                            <?php if(session('admin_role') === 'super_admin'): ?>
                                <option value="admin">Admin</option>
                            <?php elseif(session('admin_role') === 'admin'): ?>
                                <option value="telecaller">Telecaller</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" required minlength="8">
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editUserForm" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" id="edit_email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="contact_no" id="edit_contact_no" required maxlength="10" pattern="[0-9]{10}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select" name="role" id="edit_role" required>
                            <option value="admin">Admin</option>
                            <option value="telecaller">Telecaller</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">New Password (Leave blank to keep current)</label>
                        <input type="password" class="form-control" name="password" placeholder="Enter new password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this user? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <form id="deleteUserForm" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete User</button>
                </form>
            </div>
        </div>
    </div>
</div>
 
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>

<script src="<?php echo e(asset('assets/js/script.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/theme.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/plugins/feather.min.js')); ?>"></script>
<script defer src="https://fomo.codedthemes.com/pixel/jAgJNY0WuNyOO0aM7ql1AqLRKRH5d737"></script>
  <script>
        $(document).ready(function() {
        // Initialize DataTable
        $('#users-table').DataTable({
            responsive: true,
            order: [[0, 'asc']],
            pageLength: 25
        });
        // Handle edit button click
        $('.edit-user').click(function() {
            var userId = $(this).data('id');
            var name = $(this).data('name');
            var email = $(this).data('email');
            var contactNo = $(this).data('contact_no');
            var role = $(this).data('role');
            $('#editUserForm').attr('action', '/admin/users/' + userId);
            $('#edit_name').val(name);
            $('#edit_email').val(email);
            $('#edit_contact_no').val(contactNo);
            $('#edit_role').val(role);
            var editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
            editModal.show();
        });
        // Handle delete button click
        $('.delete-user').click(function() {
            var userId = $(this).data('id');
            $('#deleteUserForm').attr('action', '/admin/users/' + userId);
            
            var deleteModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
            deleteModal.show();
        });
        // Form validation
        $('#addUserForm, #editUserForm').validate({
            rules: {
                name: 'required',
                email: {
                    required: true,
                    email: true
                },
                contact_no: {
                    required: true,
                    minlength: 10,
                    maxlength: 10,
                    digits: true
                },
                role: 'required',
                password: {
                    required: function() {
                        return $('#addUserForm').length > 0;
                    },
                    minlength: 8
                },
                password_confirmation: {
                    equalTo: '#addUserForm [name="password"]'
                }
            },
            messages: {
                password_confirmation: {
                    equalTo: "Passwords do not match"
                }
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                // Handle form submission with AJAX
                var formData = new FormData(form);
                var submitBtn = $(form).find('button[type="submit"]');
                var originalText = submitBtn.text();
                submitBtn.prop('disabled', true).text('Saving...');

                $.ajax({
                    url: $(form).attr('action'),
                    type: $(form).attr('method') || 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            // Close modal
                            $(form).closest('.modal').modal('hide');
                            // Reset form
                            form.reset();
                            // Show success message
                            toastr.success(response.message);
                            // Reload page to show new user
                            setTimeout(function() {
                                location.reload();
                            }, 1000);

                            // Show upgrade prompt if applicable
                            if (response.upgrade_prompt) {
                                setTimeout(function() {
                                    Swal.fire({
                                        title: 'Plan Upgrade Suggestion',
                                        text: response.upgrade_message,
                                        icon: 'info',
                                        confirmButtonText: 'Upgrade Now',
                                        showCancelButton: true,
                                        cancelButtonText: 'Later'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            // Redirect to upgrade page (you can implement this)
                                            // window.location.href = '/admin/upgrade';
                                            toastr.info('Upgrade functionality will be implemented soon!');
                                        }
                                    });
                                }, 1500);
                            }
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON;
                        if (response && response.errors) {
                            // Handle validation errors
                            var errors = response.errors;
                            for (var field in errors) {
                                toastr.error(errors[field][0]);
                            }
                        } else {
                            toastr.error(response ? response.message : 'An error occurred');
                        }
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).text(originalText);
                    }
                });

                return false; // Prevent default form submission
            }
        });
    });
</script> 
<script>
  layout_change('light');
</script>
   
<script>
  font_change('Roboto');
</script>
 
<script>
  change_box_container('false');
</script>
 
<script>
  layout_caption_change('true');
</script>
   
<script>
  layout_rtl_change('false');
</script>
 
<script>
  preset_change('preset-1');
</script>



    <!-- [Page Specific JS] start -->
    <!-- Apex Chart -->
 
    <script src="<?php echo e(asset('assets/js/pages/dashboard-default.js')); ?>"></script>
    <!-- [Page Specific JS] end -->
<?php $__env->stopPush(); ?>



 










<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Ziucrm (1)\resources\views/layout/pages/users.blade.php ENDPATH**/ ?>