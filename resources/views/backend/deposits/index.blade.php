@extends('backend.master')
@section('title', 'Deposit Tracker')
@section('content')

<div class="mess-page-header" style="background: linear-gradient(135deg, #5e72e4 0%, #825ee4 100%);">
    <div class="d-flex align-items-center gap-3">
        <div class="header-icon-box"><i class="mdi mdi-cash-multiple"></i></div>
        <div>
            <h3>Deposit Tracker</h3>
            <p>Record cash deposits made by mess members each month</p>
        </div>
    </div>
    @canDo('deposits.create')
    <button class="btn-add-new" id="createNewDeposit" style="background: rgba(255,255,255,0.25); box-shadow: none; border: 1px solid rgba(255,255,255,0.4);">
        <i class="mdi mdi-plus"></i> Add Deposit
    </button>
    @endCanDo
</div>

<div class="row">
    <div class="col-12">
        <div class="card mess-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title"><i class="mdi mdi-cash-register text-primary"></i> All Deposit Records</h4>
                    <span class="text-muted small">Monthly cash collection log</span>
                </div>
                <div class="table-responsive">
                    <table class="table data-table w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Member</th>
                                <th>Amount (৳)</th>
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
            <div class="modal-header" style="background: linear-gradient(135deg, #5e72e4, #825ee4) !important;">
                <h5 class="modal-title" id="modelHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="depositForm">
                    <input type="hidden" name="deposit_id" id="deposit_id">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Member</label>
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
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn-save w-100" id="saveBtn" style="background: linear-gradient(135deg, #5e72e4, #825ee4);">Save Deposit</button>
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
        ajax: "{{ route('deposits.index') }}",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'date'},
            {data: 'user_name', name: 'user.name'},
            {data: 'amount'},
            {data: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'desc']]
    });

    $('#createNewDeposit').click(function () {
        $('#deposit_id').val(''); $('#depositForm').trigger("reset");
        $('#date').val("{{ date('Y-m-d') }}");
        $('#modelHeading').html('<i class="mdi mdi-cash-plus me-2"></i>Add Deposit');
        new bootstrap.Modal(document.getElementById('ajaxModel')).show();
    });

    $('body').on('click', '.editDeposit', function () {
        axios.get('/deposits/' + $(this).data('id') + '/edit').then(function (r) {
            $('#modelHeading').html('<i class="mdi mdi-cash-edit me-2"></i>Edit Deposit');
            new bootstrap.Modal(document.getElementById('ajaxModel')).show();
            $('#deposit_id').val(r.data.id); $('#user_id').val(r.data.user_id);
            $('#date').val(r.data.date); $('#amount').val(r.data.amount);
        }).catch(() => toastr.error('Something went wrong!'));
    });

    $('#depositForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('<i class="mdi mdi-loading mdi-spin"></i> Saving...');
        var fd = new FormData(this), did = $('#deposit_id').val();
        var url = did ? '/deposits/' + did : '{{ route("deposits.store") }}';
        if (did) fd.append('_method', 'PUT');
        axios.post(url, fd).then(function (r) {
            bootstrap.Modal.getInstance(document.getElementById('ajaxModel')).hide();
            table.draw(); toastr.success(r.data.success);
            $('#saveBtn').html('Save Deposit');
        }).catch(function (e) {
            $('#saveBtn').html('Save Deposit');
            if (e.response?.status === 422) Object.values(e.response.data.errors).forEach(err => toastr.error(err[0]));
            else toastr.error('An error occurred.');
        });
    });

    $('body').on('click', '.deleteDeposit', function () {
        var id = $(this).data("id");
        Swal.fire({ title: 'Delete this deposit?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#f5365c', confirmButtonText: 'Yes, delete!' })
        .then(r => { if (r.isConfirmed) { axios.delete('/deposits/' + id).then(res => { table.draw(); Swal.fire('Deleted!', res.data.success, 'success'); }); }});
    });
});
</script>
@endsection
