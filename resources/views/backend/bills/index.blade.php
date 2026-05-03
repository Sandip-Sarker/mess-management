@extends('backend.master')
@section('title', 'Bills Tracker')
@section('content')

<div class="mess-page-header" style="background: linear-gradient(135deg, #f5365c 0%, #f56036 100%);">
    <div class="d-flex align-items-center gap-3">
        <div class="header-icon-box"><i class="mdi mdi-receipt"></i></div>
        <div>
            <h3>Bills Tracker</h3>
            <p>Manage monthly utility bills — electricity, gas, rent & more</p>
        </div>
    </div>
    @canDo('bills.create')
    <button class="btn-add-new" id="createNewBill" style="background: rgba(255,255,255,0.25); box-shadow: none; border: 1px solid rgba(255,255,255,0.4);">
        <i class="mdi mdi-plus"></i> Add Bill Entry
    </button>
    @endCanDo
</div>

<div class="row">
    <div class="col-12">
        <div class="card mess-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title"><i class="mdi mdi-file-document-outline text-danger"></i> Monthly Bills Log</h4>
                    <span class="text-muted small">Track all utility and recurring expenses</span>
                </div>
                <div class="table-responsive">
                    <table class="table data-table w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Month & Year</th>
                                <th>Bill Type</th>
                                <th>Amount (৳)</th>
                                <th>Note</th>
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
            <div class="modal-header" style="background: linear-gradient(135deg, #f5365c, #f56036) !important;">
                <h5 class="modal-title" id="modelHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="billForm">
                    <input type="hidden" name="bill_id" id="bill_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Month & Year</label>
                            <input type="month" class="form-control" id="month_year" name="month_year" required value="{{ date('Y-m') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bill Type</label>
                            <select name="type" id="type" class="form-select" required>
                                <option value="">— Select Type —</option>
                                <option value="House Rent">🏠 House Rent</option>
                                <option value="Electricity Bill">⚡ Electricity Bill</option>
                                <option value="Gas Bill">🔥 Gas Bill</option>
                                <option value="Internet Bill">🌐 Internet Bill</option>
                                <option value="Water Bill">💧 Water Bill</option>
                                <option value="Khala Bill">👩 Khala Bill (Maid)</option>
                                <option value="Other">📦 Other</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Amount (৳)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="amount" name="amount" placeholder="0.00" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes (Optional)</label>
                            <input type="text" class="form-control" id="description" name="description" placeholder="Any additional notes...">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn-save w-100" id="saveBtn" style="background: linear-gradient(135deg, #f5365c, #f56036);">Save Bill Entry</button>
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
    var table = $('.data-table').DataTable({
        processing: true, serverSide: true,
        ajax: "{{ route('bills.index') }}",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'month_year'},
            {data: 'type'},
            {data: 'amount'},
            {data: 'description'},
            {data: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'desc']]
    });

    $('#createNewBill').click(function () {
        $('#bill_id').val(''); $('#billForm').trigger("reset");
        $('#month_year').val("{{ date('Y-m') }}");
        $('#modelHeading').html('<i class="mdi mdi-receipt me-2"></i>Add Bill Entry');
        new bootstrap.Modal(document.getElementById('ajaxModel')).show();
    });

    $('body').on('click', '.editBill', function () {
        axios.get('/bills/' + $(this).data('id') + '/edit').then(function (r) {
            $('#modelHeading').html('<i class="mdi mdi-receipt me-2"></i>Edit Bill Entry');
            new bootstrap.Modal(document.getElementById('ajaxModel')).show();
            $('#bill_id').val(r.data.id); $('#month_year').val(r.data.month_year);
            $('#type').val(r.data.type); $('#amount').val(r.data.amount);
            $('#description').val(r.data.description);
        }).catch(() => toastr.error('Something went wrong!'));
    });

    $('#billForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('<i class="mdi mdi-loading mdi-spin"></i> Saving...');
        var fd = new FormData(this), bid = $('#bill_id').val();
        var url = bid ? '/bills/' + bid : '{{ route("bills.store") }}';
        if (bid) fd.append('_method', 'PUT');
        axios.post(url, fd).then(function (r) {
            bootstrap.Modal.getInstance(document.getElementById('ajaxModel')).hide();
            table.draw(); toastr.success(r.data.success);
            $('#saveBtn').html('Save Bill Entry');
        }).catch(function (e) {
            $('#saveBtn').html('Save Bill Entry');
            if (e.response?.status === 422) Object.values(e.response.data.errors).forEach(err => toastr.error(err[0]));
            else toastr.error('An error occurred.');
        });
    });

    $('body').on('click', '.deleteBill', function () {
        var id = $(this).data("id");
        Swal.fire({ title: 'Delete this bill?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#f5365c', confirmButtonText: 'Yes, delete!' })
        .then(r => { if (r.isConfirmed) { axios.delete('/bills/' + id).then(res => { table.draw(); Swal.fire('Deleted!', res.data.success, 'success'); }); }});
    });
});
</script>
@endsection
