@extends('backend.master')

@section('title', 'Daily Menu Tracker')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-silverware-variant"></i>
        </span> Daily Menu
    </h3>
</div>

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h4 class="card-title">Weekly / Daily Food Menu</h4>
                    <button type="button" class="btn btn-gradient-primary btn-sm" id="createNewMenu">
                        <i class="mdi mdi-plus"></i> Add Menu
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered data-table w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>Breakfast</th>
                                <th>Lunch</th>
                                <th>Dinner</th>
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
                <form id="menuForm" name="menuForm" class="form-horizontal">
                    <input type="hidden" name="menu_id" id="menu_id">
                    
                    <div class="form-group mb-3">
                        <label class="col-sm-12 control-label">Date</label>
                        <div class="col-sm-12">
                            <input type="date" id="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="control-label">Breakfast</label>
                        <input type="text" id="breakfast" name="breakfast" class="form-control" placeholder="e.g. Dim Vaji, Dal">
                    </div>

                    <div class="form-group mb-3">
                        <label class="control-label">Lunch</label>
                        <input type="text" id="lunch" name="lunch" class="form-control" placeholder="e.g. Rice, Fish, Vorta">
                    </div>

                    <div class="form-group mb-3">
                        <label class="control-label">Dinner</label>
                        <input type="text" id="dinner" name="dinner" class="form-control" placeholder="e.g. Rice, Chicken, Dal">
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
      
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('menus.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'date', name: 'date'},
            {data: 'breakfast', name: 'breakfast'},
            {data: 'lunch', name: 'lunch'},
            {data: 'dinner', name: 'dinner'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'desc']]
    });
      
    $('#createNewMenu').click(function () {
        $('#saveBtn').val("create-menu");
        $('#menu_id').val('');
        $('#menuForm').trigger("reset");
        $('#date').val("{{ date('Y-m-d') }}");
        $('#modelHeading').html("Add Menu");
        var myModal = new bootstrap.Modal(document.getElementById('ajaxModel'));
        myModal.show();
    });
      
    $('body').on('click', '.editMenu', function () {
      var menu_id = $(this).data('id');
      axios.get('/menus/' + menu_id + '/edit')
        .then(function (response) {
            $('#modelHeading').html("Edit Menu");
            $('#saveBtn').val("edit-menu");
            
            var myModal = new bootstrap.Modal(document.getElementById('ajaxModel'));
            myModal.show();
            
            $('#menu_id').val(response.data.id);
            $('#date').val(response.data.date);
            $('#breakfast').val(response.data.breakfast);
            $('#lunch').val(response.data.lunch);
            $('#dinner').val(response.data.dinner);
        })
        .catch(function (error) {
            toastr.error('Something went wrong!');
        });
    });
      
    $('#menuForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('Sending..');
        
        var formData = new FormData(this);
        var menu_id = $('#menu_id').val();
        var url = menu_id ? '/menus/' + menu_id : '{{ route("menus.store") }}';
        
        if(menu_id){
            formData.append('_method', 'PUT');
        }
      
        axios.post(url, formData)
          .then(function (response) {
              $('#menuForm').trigger("reset");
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
      
    $('body').on('click', '.deleteMenu', function () {
        var menu_id = $(this).data("id");
        
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                axios.delete('/menus/' + menu_id)
                .then(function (response) {
                    table.draw();
                    Swal.fire('Deleted!', response.data.success, 'success')
                })
                .catch(function (error) {
                    Swal.fire('Error!', 'Something went wrong.', 'error')
                });
            }
        })
    });
      
  });
</script>
@endsection
