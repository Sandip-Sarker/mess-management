@extends('backend.master')
@section('title', 'Bazar Tracker')
@section('content')

<div class="mess-page-header" style="background: linear-gradient(135deg, #2dce89 0%, #2dcecc 100%);">
    <div class="d-flex align-items-center gap-3">
        <div class="header-icon-box"><i class="mdi mdi-cart"></i></div>
        <div>
            <h3>Bazar Tracker</h3>
            <p>Track daily market expenses made by members</p>
        </div>
    </div>
    @canDo('bazars.create')
    <button class="btn-add-new" id="createNewBazar" style="background: rgba(255,255,255,0.25); box-shadow: none; border: 1px solid rgba(255,255,255,0.4);">
        <i class="mdi mdi-plus"></i> Add Bazar Entry
    </button>
    @endCanDo
</div>

<div class="row">
    <div class="col-12">
        <div class="card mess-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title"><i class="mdi mdi-cart-outline text-success"></i> Bazar Expense Log</h4>
                    <span class="text-muted small">All market purchases recorded here</span>
                </div>
                <div class="table-responsive">
                    <table class="table data-table w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Shopper</th>
                                <th>Amount (৳)</th>
                                <th>Items / Description</th>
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
            <div class="modal-header" style="background: linear-gradient(135deg, #2dce89, #2dcecc) !important;">
                <h5 class="modal-title" id="modelHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="bazarForm">
                    <input type="hidden" name="bazar_id" id="bazar_id">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Who shopped?</label>
                            <select name="user_id" id="user_id" class="form-select" required>
                                <option value="">— Select Member —</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Amount (৳)</label>
                            <input type="number" step="0.01" min="1" class="form-control" id="amount" name="amount" placeholder="0.00" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Items / Description</label>
                            <input type="text" class="form-control" id="description" name="description" placeholder="e.g. Fish, Vegetables, Oil...">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn-save w-100" id="saveBtn" style="background: linear-gradient(135deg, #2dce89, #2dcecc);">Save Bazar Entry</button>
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
        ajax: "{{ route('bazars.index') }}",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'date'},
            {data: 'user_name', name: 'user.name'},
            {data: 'amount'},
            {data: 'description'},
            {data: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'desc']]
    });

    $('#createNewBazar').click(function () {
        $('#bazar_id').val(''); $('#bazarForm').trigger("reset");
        $('#date').val("{{ date('Y-m-d') }}");
        $('#modelHeading').html('<i class="mdi mdi-cart me-2"></i>Add Bazar Entry');
        new bootstrap.Modal(document.getElementById('ajaxModel')).show();
    });

    $('body').on('click', '.editBazar', function () {
        axios.get('/bazars/' + $(this).data('id') + '/edit').then(function (r) {
            $('#modelHeading').html('<i class="mdi mdi-cart me-2"></i>Edit Bazar Entry');
            new bootstrap.Modal(document.getElementById('ajaxModel')).show();
            $('#bazar_id').val(r.data.id); $('#user_id').val(r.data.user_id);
            $('#date').val(r.data.date); $('#amount').val(r.data.amount);
            $('#description').val(r.data.description);
        }).catch(() => toastr.error('Something went wrong!'));
    });

    $('#bazarForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('<i class="mdi mdi-loading mdi-spin"></i> Saving...');
        var fd = new FormData(this), bid = $('#bazar_id').val();
        var url = bid ? '/bazars/' + bid : '{{ route("bazars.store") }}';
        if (bid) fd.append('_method', 'PUT');
        axios.post(url, fd).then(function (r) {
            bootstrap.Modal.getInstance(document.getElementById('ajaxModel')).hide();
            table.draw(); toastr.success(r.data.success);
            $('#saveBtn').html('Save Bazar Entry');
        }).catch(function (e) {
            $('#saveBtn').html('Save Bazar Entry');
            if (e.response?.status === 422) Object.values(e.response.data.errors).forEach(err => toastr.error(err[0]));
            else toastr.error('An error occurred.');
        });
    });

    $('body').on('click', '.deleteBazar', function () {
        var id = $(this).data("id");
        Swal.fire({ title: 'Delete this entry?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#f5365c', confirmButtonText: 'Yes, delete!' })
        .then(r => { if (r.isConfirmed) { axios.delete('/bazars/' + id).then(res => { table.draw(); Swal.fire('Deleted!', res.data.success, 'success'); }); }});
    });
});
</script>
@endsection
