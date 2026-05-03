@extends('backend.master')
@section('title', 'Meal Tracker')
@section('content')

<div class="mess-page-header">
    <div class="d-flex align-items-center gap-3">
        <div class="header-icon-box"><i class="mdi mdi-food"></i></div>
        <div>
            <h3>Meal Tracker</h3>
            <p>Record and manage daily breakfast, lunch & dinner entries</p>
        </div>
    </div>
    @canDo('meals.create')
    <button class="btn-add-new" id="createNewMeal">
        <i class="mdi mdi-plus"></i> Add Meal Entry
    </button>
    @endCanDo
</div>

<div class="row">
    <div class="col-12">
        <div class="card mess-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title"><i class="mdi mdi-format-list-bulleted text-primary"></i> All Meal Records</h4>
                    <span class="text-muted small">Daily meal tracking log</span>
                </div>
                <div class="table-responsive">
                    <table class="table data-table w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Member</th>
                                <th>Breakfast</th>
                                <th>Lunch</th>
                                <th>Dinner</th>
                                <th>Total</th>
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
                <form id="mealForm">
                    <input type="hidden" name="meal_id" id="meal_id">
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
                        <div class="col-12">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">☀️ Breakfast</label>
                            <input type="number" step="0.5" min="0" class="form-control" id="breakfast" name="breakfast" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">🌤 Lunch</label>
                            <input type="number" step="0.5" min="0" class="form-control" id="lunch" name="lunch" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">🌙 Dinner</label>
                            <input type="number" step="0.5" min="0" class="form-control" id="dinner" name="dinner" value="0" required>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn-save w-100" id="saveBtn">Save Meal Entry</button>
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
        ajax: "{{ route('meals.index') }}",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'date'},
            {data: 'user_name', name: 'user.name'},
            {data: 'breakfast'},
            {data: 'lunch'},
            {data: 'dinner'},
            {data: 'total', orderable: false, searchable: false},
            {data: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'desc']]
    });

    $('#createNewMeal').click(function () {
        $('#meal_id').val(''); $('#mealForm').trigger("reset");
        $('#date').val("{{ date('Y-m-d') }}");
        $('#modelHeading').html('<i class="mdi mdi-food me-2"></i>Add Meal Entry');
        new bootstrap.Modal(document.getElementById('ajaxModel')).show();
    });

    $('body').on('click', '.editMeal', function () {
        axios.get('/meals/' + $(this).data('id') + '/edit').then(function (r) {
            $('#modelHeading').html('<i class="mdi mdi-food me-2"></i>Edit Meal Entry');
            new bootstrap.Modal(document.getElementById('ajaxModel')).show();
            $('#meal_id').val(r.data.id);
            $('#user_id').val(r.data.user_id);
            $('#date').val(r.data.date);
            $('#breakfast').val(r.data.breakfast);
            $('#lunch').val(r.data.lunch);
            $('#dinner').val(r.data.dinner);
        }).catch(() => toastr.error('Something went wrong!'));
    });

    $('#mealForm').submit(function (e) {
        e.preventDefault();
        $('#saveBtn').html('<i class="mdi mdi-loading mdi-spin"></i> Saving...');
        var fd = new FormData(this), mid = $('#meal_id').val();
        var url = mid ? '/meals/' + mid : '{{ route("meals.store") }}';
        if (mid) fd.append('_method', 'PUT');
        axios.post(url, fd).then(function (r) {
            bootstrap.Modal.getInstance(document.getElementById('ajaxModel')).hide();
            table.draw(); toastr.success(r.data.success);
            $('#saveBtn').html('Save Meal Entry');
        }).catch(function (e) {
            $('#saveBtn').html('Save Meal Entry');
            if (e.response?.status === 422) Object.values(e.response.data.errors).forEach(err => toastr.error(err[0]));
            else toastr.error('An error occurred.');
        });
    });

    $('body').on('click', '.deleteMeal', function () {
        var id = $(this).data("id");
        Swal.fire({ title: 'Delete this entry?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#f5365c', confirmButtonText: 'Yes, delete!' })
        .then(r => { if (r.isConfirmed) { axios.delete('/meals/' + id).then(res => { table.draw(); Swal.fire('Deleted!', res.data.success, 'success'); }); }});
    });
});
</script>
@endsection
