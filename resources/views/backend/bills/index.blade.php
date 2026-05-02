@extends('backend.master')

@section('title', 'Bills Tracker')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-receipt"></i>
        </span> Bills Tracker
    </h3>
</div>

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h4 class="card-title">All Monthly Bills</h4>
                    <button type="button" class="btn btn-gradient-primary btn-sm" id="createNewBill">
                        <i class="mdi mdi-plus"></i> Add Bill Entry
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered data-table w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Month & Year</th>
                                <th>Bill Type</th>
                                <th>Amount (৳)</th>
                                <th>Description</th>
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
                <form id="billForm" name="billForm" class="form-horizontal">
                    <input type="hidden" name="bill_id" id="bill_id">
                    
                    <div class="form-group mb-3">
                        <label class="col-sm-12 control-label">Month & Year</label>
                        <div class="col-sm-12">
                            <!-- input type="month" gives YYYY-MM which matches our validation -->
                            <input type="month" id="month_year" name="month_year" class="form-control" required value="{{ date('Y-m') }}">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="type" class="col-sm-12 control-label">Bill Type</label>
                        <div class="col-sm-12">
                            <select name="type" id="type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="House Rent">House Rent</option>
                                <option value="Electricity Bill">Electricity Bill</option>
                                <option value="Gas Bill">Gas Bill</option>
                                <option value="Internet Bill">Internet Bill</option>
                                <option value="Water Bill">Water Bill</option>
                                <option value="Khala Bill">Khala Bill (Maid)</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="control-label">Amount (৳)</label>
                        <input type="number" step="0.01" min="0" id="amount" name="amount" class="form-control" placeholder="Enter amount" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="control-label">Description (Optional)</label>
                        <input type="text" id="description" name="description" class="form-control" placeholder="Any additional notes">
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
        ajax: "{{ route('bills.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'month_year', name: 'month_year'},
            {data: 'type', name: 'type'},
            {data: 'amount', name: 'amount'},
            {data: 'description', name: 'description'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'desc']]
    });
      
    $('#createNewBill').click(function () {
        $('#saveBtn').val("create-bill");
        $('#bill_id').val('');
        $('#billForm').trigger("reset");
        $('#month_year').val("{{ date('Y-m') }}");
        $('#modelHeading').html("Add Bill Entry");
        var myModal = new bootstrap.Modal(document.getElementById('ajaxModel'));
        myModal.show();
    });
      
    $('body').on('click', '.editBill', function () {
      var bill_id = $(this).data('id');
      axios.get('/bills/' + bill_id + '/edit')
        .then(function (response) {
            $('#modelHeading').html("Edit Bill Entry");
            $('#saveBtn').val("edit-bill");
            
            var myModal = new bootstrap.Modal(document.getElementById('ajaxModel'));
            myModal.show();
            
            $('#bill_id').val(response.data.id);
            $('#month_year').val(response.data.month_year);
            $('#type').val(response.data.type);
            $('#amount').val(response.data.amount);
            $('#description').val(response.data.description);
        })
        .catch(function (error) {
            toastr.error('Something went wrong!');
        });
    });
      
    $('#billForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('Sending..');
        
        var formData = new FormData(this);
        var bill_id = $('#bill_id').val();
        var url = bill_id ? '/bills/' + bill_id : '{{ route("bills.store") }}';
        
        if(bill_id){
            formData.append('_method', 'PUT');
        }
      
        axios.post(url, formData)
          .then(function (response) {
              $('#billForm').trigger("reset");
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
      
    $('body').on('click', '.deleteBill', function () {
        var bill_id = $(this).data("id");
        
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
                axios.delete('/bills/' + bill_id)
                .then(function (response) {
                    table.draw();
                    Swal.fire(
                        'Deleted!',
                        response.data.success,
                        'success'
                    )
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
