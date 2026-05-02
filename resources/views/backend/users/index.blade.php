@extends('backend.master')

@section('title', 'User Management')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-account-multiple"></i>
        </span> User Management
    </h3>
</div>

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h4 class="card-title">All Members</h4>
                    <button type="button" class="btn btn-gradient-primary btn-sm" id="createNewUser">
                        <i class="mdi mdi-plus"></i> Add New Member
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered data-table w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Action</th>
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

<!-- Modal -->
<div class="modal fade" id="ajaxModel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading"></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="userForm" name="userForm" class="form-horizontal" enctype="multipart/form-data">
                    <input type="hidden" name="user_id" id="user_id">
                    
                    <div class="form-group mb-3">
                        <label for="name" class="col-sm-12 control-label">Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="col-sm-12 control-label">Email</label>
                        <div class="col-sm-12">
                            <input type="email" id="email" name="email" placeholder="Enter Email" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="col-sm-12 control-label">Phone</label>
                        <div class="col-sm-12">
                            <input type="text" id="phone" name="phone" placeholder="Enter Phone" class="form-control">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="col-sm-12 control-label">Role</label>
                        <div class="col-sm-12">
                            <select name="role" id="role" class="form-select" required>
                                <option value="Member">Member</option>
                                <option value="Manager">Manager</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="col-sm-12 control-label">Password</label>
                        <div class="col-sm-12">
                            <input type="password" id="password" name="password" placeholder="Enter Password" class="form-control">
                            <small class="text-muted" id="passwordHelp">Leave blank if you don't want to change it.</small>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="col-sm-12 control-label">Image</label>
                        <div class="col-sm-12">
                            <input type="file" id="image" name="image" class="dropify" data-height="100" />
                        </div>
                    </div>
      
                    <div class="col-sm-offset-2 col-sm-10 mt-4">
                        <button type="submit" class="btn btn-gradient-primary" id="saveBtn" value="create">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="text/javascript">
  $(function () {
      
    // Initialize Dropify
    $('.dropify').dropify();

    // DataTable Init
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('users.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'image', name: 'image', orderable: false, searchable: false},
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'phone', name: 'phone'},
            {data: 'role', name: 'role'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
      
    // Create New User
    $('#createNewUser').click(function () {
        $('#saveBtn').val("create-user");
        $('#user_id').val('');
        $('#userForm').trigger("reset");
        $('#modelHeading').html("Create New User");
        $('#passwordHelp').hide();
        $('#password').attr('required', true);
        
        // Reset Dropify
        var drEvent = $('#image').dropify();
        drEvent = drEvent.data('dropify');
        drEvent.resetPreview();
        drEvent.clearElement();
        drEvent.settings.defaultFile = '';
        drEvent.destroy();
        drEvent.init();

        var myModal = new bootstrap.Modal(document.getElementById('ajaxModel'));
        myModal.show();
    });
      
    // Edit User
    $('body').on('click', '.editUser', function () {
      var user_id = $(this).data('id');
      axios.get('/users/' + user_id + '/edit')
        .then(function (response) {
            $('#modelHeading').html("Edit User");
            $('#saveBtn').val("edit-user");
            
            var myModal = new bootstrap.Modal(document.getElementById('ajaxModel'));
            myModal.show();
            
            $('#user_id').val(response.data.id);
            $('#name').val(response.data.name);
            $('#email').val(response.data.email);
            $('#phone').val(response.data.phone);
            $('#role').val(response.data.role);
            $('#password').attr('required', false);
            $('#passwordHelp').show();

            // Set Dropify image
            var drEvent = $('#image').dropify();
            drEvent = drEvent.data('dropify');
            drEvent.resetPreview();
            drEvent.clearElement();
            
            if(response.data.image_url) {
                drEvent.settings.defaultFile = response.data.image_url;
                drEvent.destroy();
                drEvent.init();
            }
        })
        .catch(function (error) {
            toastr.error('Something went wrong!');
        });
    });
      
    // Save Form
    $('#userForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('Sending..');
        
        var formData = new FormData(this);
        var user_id = $('#user_id').val();
        var url = user_id ? '/users/' + user_id : '{{ route("users.store") }}';
        
        if(user_id){
            formData.append('_method', 'PUT');
        }
      
        axios.post(url, formData)
          .then(function (response) {
              $('#userForm').trigger("reset");
              $('#ajaxModel').modal('hide');
              var modal = bootstrap.Modal.getInstance(document.getElementById('ajaxModel'));
              modal.hide();

              table.draw();
              toastr.success(response.data.success);
              $('#saveBtn').html('Save changes');
          })
          .catch(function (error) {
              $('#saveBtn').html('Save changes');
              if(error.response && error.response.status === 422) {
                  let errors = error.response.data.errors;
                  for (let key in errors) {
                      toastr.error(errors[key][0]);
                  }
              } else {
                  toastr.error('An error occurred. Please try again.');
              }
          });
    });
      
    // Delete User
    $('body').on('click', '.deleteUser', function () {
        var user_id = $(this).data("id");
        
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                axios.delete('/users/' + user_id)
                .then(function (response) {
                    table.draw();
                    Swal.fire(
                        'Deleted!',
                        response.data.success,
                        'success'
                    )
                })
                .catch(function (error) {
                    Swal.fire(
                        'Error!',
                        'Something went wrong.',
                        'error'
                    )
                });
            }
        })
    });
      
  });
</script>
@endsection
