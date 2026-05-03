@extends('backend.master')
@section('title', 'Daily Menu')
@section('content')

<div class="mess-page-header" style="background: linear-gradient(135deg, #fb6340 0%, #fbb140 100%);">
    <div class="d-flex align-items-center gap-3">
        <div class="header-icon-box"><i class="mdi mdi-silverware-variant"></i></div>
        <div>
            <h3>Daily Menu</h3>
            <p>Plan and publish what's being cooked each day for the mess</p>
        </div>
    </div>
    <button class="btn-add-new" id="createNewMenu" style="background: rgba(255,255,255,0.25); box-shadow: none; border: 1px solid rgba(255,255,255,0.4);">
        <i class="mdi mdi-plus"></i> Add Menu
    </button>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mess-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title"><i class="mdi mdi-food-variant text-warning"></i> Food Menu Log</h4>
                    <span class="text-muted small">Daily breakfast, lunch and dinner plan</span>
                </div>
                <div class="table-responsive">
                    <table class="table data-table w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>☀️ Breakfast</th>
                                <th>🌤 Lunch</th>
                                <th>🌙 Dinner</th>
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
            <div class="modal-header" style="background: linear-gradient(135deg, #fb6340, #fbb140) !important;">
                <h5 class="modal-title" id="modelHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="menuForm">
                    <input type="hidden" name="menu_id" id="menu_id">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">☀️ Breakfast Menu</label>
                            <input type="text" class="form-control" id="breakfast" name="breakfast" placeholder="e.g. Dim Vaji, Bread, Dal...">
                        </div>
                        <div class="col-12">
                            <label class="form-label">🌤 Lunch Menu</label>
                            <input type="text" class="form-control" id="lunch" name="lunch" placeholder="e.g. Rice, Fish Curry, Vorta...">
                        </div>
                        <div class="col-12">
                            <label class="form-label">🌙 Dinner Menu</label>
                            <input type="text" class="form-control" id="dinner" name="dinner" placeholder="e.g. Rice, Chicken, Dal...">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn-save w-100" id="saveBtn" style="background: linear-gradient(135deg, #fb6340, #fbb140);">Save Menu</button>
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
        ajax: "{{ route('menus.index') }}",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'date'},
            {data: 'breakfast'},
            {data: 'lunch'},
            {data: 'dinner'},
            {data: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'desc']]
    });

    $('#createNewMenu').click(function () {
        $('#menu_id').val(''); $('#menuForm').trigger("reset");
        $('#date').val("{{ date('Y-m-d') }}");
        $('#modelHeading').html('<i class="mdi mdi-silverware-variant me-2"></i>Add Today\'s Menu');
        new bootstrap.Modal(document.getElementById('ajaxModel')).show();
    });

    $('body').on('click', '.editMenu', function () {
        axios.get('/menus/' + $(this).data('id') + '/edit').then(function (r) {
            $('#modelHeading').html('<i class="mdi mdi-silverware-variant me-2"></i>Edit Menu');
            new bootstrap.Modal(document.getElementById('ajaxModel')).show();
            $('#menu_id').val(r.data.id); $('#date').val(r.data.date);
            $('#breakfast').val(r.data.breakfast); $('#lunch').val(r.data.lunch);
            $('#dinner').val(r.data.dinner);
        }).catch(() => toastr.error('Something went wrong!'));
    });

    $('#menuForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('<i class="mdi mdi-loading mdi-spin"></i> Saving...');
        var fd = new FormData(this), mid = $('#menu_id').val();
        var url = mid ? '/menus/' + mid : '{{ route("menus.store") }}';
        if (mid) fd.append('_method', 'PUT');
        axios.post(url, fd).then(function (r) {
            bootstrap.Modal.getInstance(document.getElementById('ajaxModel')).hide();
            table.draw(); toastr.success(r.data.success);
            $('#saveBtn').html('Save Menu');
        }).catch(function (e) {
            $('#saveBtn').html('Save Menu');
            if (e.response?.status === 422) Object.values(e.response.data.errors).forEach(err => toastr.error(err[0]));
            else toastr.error('An error occurred.');
        });
    });

    $('body').on('click', '.deleteMenu', function () {
        var id = $(this).data("id");
        Swal.fire({ title: 'Delete this menu?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#f5365c', confirmButtonText: 'Yes, delete!' })
        .then(r => { if (r.isConfirmed) { axios.delete('/menus/' + id).then(res => { table.draw(); Swal.fire('Deleted!', res.data.success, 'success'); }); }});
    });
});
</script>
@endsection
