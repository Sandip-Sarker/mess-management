@extends('backend.master')

@section('title', 'Deposit Tracker')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-cash-multiple"></i>
        </span> Deposit Tracker
    </h3>
</div>

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h4 class="card-title">All Member Deposits</h4>
                    <button type="button" class="btn btn-gradient-primary btn-sm" id="createNewDeposit">
                        <i class="mdi mdi-plus"></i> Add Deposit
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered data-table w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>Member</th>
                                <th>Amount (৳)</th>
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
                <form id="depositForm" name="depositForm" class="form-horizontal">
                    <input type="hidden" name="deposit_id" id="deposit_id">
                    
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

                    <div class="form-group mb-3">
                        <label class="control-label">Amount (৳)</label>
                        <input type="number" step="0.01" min="1" id="amount" name="amount" class="form-control" placeholder="Enter amount" required>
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
        ajax: "{{ route('deposits.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'date', name: 'date'},
            {data: 'user_name', name: 'user.name'},
            {data: 'amount', name: 'amount'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'desc']]
    });
      
    $('#createNewDeposit').click(function () {
        $('#saveBtn').val("create-deposit");
        $('#deposit_id').val('');
        $('#depositForm').trigger("reset");
        $('#date').val("{{ date('Y-m-d') }}");
        $('#modelHeading').html("Add Deposit");
        var myModal = new bootstrap.Modal(document.getElementById('ajaxModel'));
        myModal.show();
    });
      
    $('body').on('click', '.editDeposit', function () {
      var deposit_id = $(this).data('id');
      axios.get('/deposits/' + deposit_id + '/edit')
        .then(function (response) {
            $('#modelHeading').html("Edit Deposit");
            $('#saveBtn').val("edit-deposit");
            
            var myModal = new bootstrap.Modal(document.getElementById('ajaxModel'));
            myModal.show();
            
            $('#deposit_id').val(response.data.id);
            $('#user_id').val(response.data.user_id);
            $('#date').val(response.data.date);
            $('#amount').val(response.data.amount);
        })
        .catch(function (error) {
            toastr.error('Something went wrong!');
        });
    });
      
    $('#depositForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('Sending..');
        
        var formData = new FormData(this);
        var deposit_id = $('#deposit_id').val();
        var url = deposit_id ? '/deposits/' + deposit_id : '{{ route("deposits.store") }}';
        
        if(deposit_id){
            formData.append('_method', 'PUT');
        }
      
        axios.post(url, formData)
          .then(function (response) {
              $('#depositForm').trigger("reset");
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
      
    $('body').on('click', '.deleteDeposit', function () {
        var deposit_id = $(this).data("id");
        
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                axios.delete('/deposits/' + deposit_id)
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
