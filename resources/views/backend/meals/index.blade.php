@extends('backend.master')

@section('title', 'Meal Tracker')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-food"></i>
        </span> Meal Tracker
    </h3>
</div>

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h4 class="card-title">All Meals</h4>
                    <button type="button" class="btn btn-gradient-primary btn-sm" id="createNewMeal">
                        <i class="mdi mdi-plus"></i> Add Meal Entry
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered data-table w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>Member Name</th>
                                <th>Breakfast</th>
                                <th>Lunch</th>
                                <th>Dinner</th>
                                <th>Total</th>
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
                <form id="mealForm" name="mealForm" class="form-horizontal">
                    <input type="hidden" name="meal_id" id="meal_id">
                    
                    <div class="form-group mb-3">
                        <label for="user_id" class="col-sm-12 control-label">Member</label>
                        <div class="col-sm-12">
                            <select name="user_id" id="user_id" class="form-select" required>
                                <option value="">Select Member</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="col-sm-12 control-label">Date</label>
                        <div class="col-sm-12">
                            <input type="date" id="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="control-label">Breakfast</label>
                                <input type="number" step="0.5" min="0" id="breakfast" name="breakfast" class="form-control" value="0" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="control-label">Lunch</label>
                                <input type="number" step="0.5" min="0" id="lunch" name="lunch" class="form-control" value="0" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="control-label">Dinner</label>
                                <input type="number" step="0.5" min="0" id="dinner" name="dinner" class="form-control" value="0" required>
                            </div>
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
      
    // DataTable Init
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('meals.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'date', name: 'date'},
            {data: 'user_name', name: 'user.name'},
            {data: 'breakfast', name: 'breakfast'},
            {data: 'lunch', name: 'lunch'},
            {data: 'dinner', name: 'dinner'},
            {data: 'total', name: 'total', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'desc']]
    });
      
    // Create New Meal
    $('#createNewMeal').click(function () {
        $('#saveBtn').val("create-meal");
        $('#meal_id').val('');
        $('#mealForm').trigger("reset");
        $('#date').val("{{ date('Y-m-d') }}");
        $('#modelHeading').html("Add Meal Entry");
        var myModal = new bootstrap.Modal(document.getElementById('ajaxModel'));
        myModal.show();
    });
      
    // Edit Meal
    $('body').on('click', '.editMeal', function () {
      var meal_id = $(this).data('id');
      axios.get('/meals/' + meal_id + '/edit')
        .then(function (response) {
            $('#modelHeading').html("Edit Meal Entry");
            $('#saveBtn').val("edit-meal");
            
            var myModal = new bootstrap.Modal(document.getElementById('ajaxModel'));
            myModal.show();
            
            $('#meal_id').val(response.data.id);
            $('#user_id').val(response.data.user_id);
            $('#date').val(response.data.date);
            $('#breakfast').val(response.data.breakfast);
            $('#lunch').val(response.data.lunch);
            $('#dinner').val(response.data.dinner);
        })
        .catch(function (error) {
            toastr.error('Something went wrong!');
        });
    });
      
    // Save Form
    $('#mealForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('Sending..');
        
        var formData = new FormData(this);
        var meal_id = $('#meal_id').val();
        var url = meal_id ? '/meals/' + meal_id : '{{ route("meals.store") }}';
        
        if(meal_id){
            formData.append('_method', 'PUT');
        }
      
        axios.post(url, formData)
          .then(function (response) {
              $('#mealForm').trigger("reset");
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
      
    // Delete Meal
    $('body').on('click', '.deleteMeal', function () {
        var meal_id = $(this).data("id");
        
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
                axios.delete('/meals/' + meal_id)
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
