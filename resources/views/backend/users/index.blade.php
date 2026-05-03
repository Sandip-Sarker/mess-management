@extends('backend.master')
@section('title', 'User Management')
@section('content')

<div class="mess-page-header">
    <div class="d-flex align-items-center gap-3">
        <div class="header-icon-box"><i class="mdi mdi-account-multiple"></i></div>
        <div>
            <h3>User Management</h3>
            <p>Manage mess members, roles and their access</p>
        </div>
    </div>
    @canDo('users.create')
    <button class="btn-add-new" id="createNewUser">
        <i class="mdi mdi-plus"></i> Add New Member
    </button>
    @endCanDo
</div>

<div class="row">
    <div class="col-12">
        <div class="card mess-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title"><i class="mdi mdi-format-list-bulleted text-primary"></i> All Members</h4>
                    <span class="text-muted small">Showing all registered members</span>
                </div>
                <div class="table-responsive">
                    <table class="table data-table w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Avatar</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="ajaxModel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modelHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="userForm" enctype="multipart/form-data">
                    <input type="hidden" name="user_id" id="user_id">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="01XXXXXXXXX">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="Member">Member</option>
                                <option value="Manager">Manager</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Password <span id="passwordHelp" class="text-muted fw-normal text-lowercase">(leave blank to keep unchanged)</span></label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Min 8 characters">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Profile Image</label>
                            <input type="file" id="image" name="image" class="dropify" data-height="90"/>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn-save w-100" id="saveBtn">Save Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function () {
    // Initialize dropify if available
    if ($.fn.dropify) {
        $('.dropify').dropify();
    }

    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('users.index') }}",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'image', orderable: false, searchable: false},
            {data: 'name'},
            {data: 'email'},
            {data: 'phone'},
            {data: 'role'},
            {data: 'action', orderable: false, searchable: false},
        ]
    });

    // Helper: get or create modal instance
    function getModal() {
        var el = document.getElementById('ajaxModel');
        return bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
    }

    // Helper: safely reset dropify
    function resetDropify(defaultFile) {
        try {
            if ($.fn.dropify) {
                var dr = $('#image').data('dropify');
                if (dr) {
                    dr.resetPreview();
                    dr.clearElement();
                    dr.settings.defaultFile = defaultFile || '';
                    dr.destroy();
                    dr.init();
                }
            }
        } catch(e) {
            console.warn('Dropify reset error:', e);
        }
    }

    $('#createNewUser').click(function () {
        $('#user_id').val('');
        $('#userForm')[0].reset();
        $('#modelHeading').html('<i class="mdi mdi-account-plus me-2"></i>Add New Member');
        $('#passwordHelp').hide();
        $('#password').attr('required', true);
        $('#saveBtn').html('Save Member');

        // Open modal first — then reset dropify safely
        getModal().show();
        setTimeout(function() { resetDropify(''); }, 300);
    });

    $('body').on('click', '.editUser', function () {
        axios.get('/users/' + $(this).data('id') + '/edit').then(function (r) {
            $('#modelHeading').html('<i class="mdi mdi-account-edit me-2"></i>Edit Member');
            $('#user_id').val(r.data.id);
            $('#name').val(r.data.name);
            $('#email').val(r.data.email);
            $('#phone').val(r.data.phone);
            $('#role').val(r.data.role);
            $('#password').attr('required', false);
            $('#passwordHelp').show();
            $('#saveBtn').html('Save Member');

            getModal().show();
            setTimeout(function() { resetDropify(r.data.image_url || ''); }, 300);
        }).catch(function() { toastr.error('Something went wrong!'); });
    });

    $('#userForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('<i class="mdi mdi-loading mdi-spin"></i> Saving...');
        var fd = new FormData(this), uid = $('#user_id').val();
        var url = uid ? '/users/' + uid : '{{ route("users.store") }}';
        if (uid) fd.append('_method', 'PUT');
        axios.post(url, fd).then(function (r) {
            getModal().hide();
            table.draw();
            toastr.success(r.data.success);
            $('#saveBtn').html('Save Member');
        }).catch(function (e) {
            $('#saveBtn').html('Save Member');
            if (e.response && e.response.status === 422) {
                Object.values(e.response.data.errors).forEach(function(err) { toastr.error(err[0]); });
            } else {
                toastr.error('An error occurred.');
            }
        });
    });

    $('body').on('click', '.deleteUser', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Delete Member?',
            text: 'This cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f5365c',
            confirmButtonText: 'Yes, delete!'
        }).then(function(r) {
            if (r.isConfirmed) {
                axios.delete('/users/' + id).then(function(res) {
                    table.draw();
                    Swal.fire('Deleted!', res.data.success, 'success');
                });
            }
        });
    });
});
</script>
@endsection
