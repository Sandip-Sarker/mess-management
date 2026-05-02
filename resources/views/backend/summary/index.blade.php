@extends('backend.master')

@section('title', 'Month Summary')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-calculator"></i>
        </span> Monthly Mess Summary
    </h3>
    <div class="d-flex align-items-center">
        <form method="GET" action="{{ route('summary.index') }}" class="d-flex align-items-center me-3 d-print-none">
            <input type="month" name="month" class="form-control me-2" value="{{ $month }}" required>
            <button type="submit" class="btn btn-gradient-primary btn-sm">Filter</button>
        </form>
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm d-print-none">
            <i class="mdi mdi-printer"></i> Print / Save PDF
        </button>
    </div>
</div>

<div class="row">
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-danger card-img-holder text-white">
            <div class="card-body p-4">
                <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Total Meals <i class="mdi mdi-food mdi-24px float-end"></i></h4>
                <h2 class="mb-5">{{ number_format($totalMealsOverall, 1) }}</h2>
                <h6 class="card-text">Total meals consumed</h6>
            </div>
        </div>
    </div>
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-info card-img-holder text-white">
            <div class="card-body p-4">
                <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Total Bazar <i class="mdi mdi-cart mdi-24px float-end"></i></h4>
                <h2 class="mb-5">৳ {{ number_format($totalBazar, 2) }}</h2>
                <h6 class="card-text">Total market expense</h6>
            </div>
        </div>
    </div>
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-success card-img-holder text-white">
            <div class="card-body p-4">
                <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Meal Rate <i class="mdi mdi-chart-line mdi-24px float-end"></i></h4>
                <h2 class="mb-5">৳ {{ number_format($mealRate, 2) }}</h2>
                <h6 class="card-text">Per meal cost</h6>
            </div>
        </div>
    </div>
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-primary card-img-holder text-white">
            <div class="card-body p-4">
                <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Total Bills <i class="mdi mdi-receipt mdi-24px float-end"></i></h4>
                <h2 class="mb-5">৳ {{ number_format($totalBills, 2) }}</h2>
                <h6 class="card-text">Per Member Bill: ৳ {{ number_format($perUserBill, 2) }}</h6>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Member Balance Breakdown ({{ date('F Y', strtotime($month)) }})</h4>
                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-striped text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Member Name</th>
                                <th>Total Meals</th>
                                <th>Meal Cost (৳)</th>
                                <th>Additional Bills (৳)</th>
                                <th>Total Cost (৳)</th>
                                <th>Total Deposit/Bazar (৳)</th>
                                <th>Net Balance (৳)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($userSummaries as $summary)
                            <tr>
                                <td class="text-start fw-bold">
                                    @if($summary['user']->image)
                                        <img src="{{ asset('storage/'.$summary['user']->image) }}" class="me-2" style="width:30px; height:30px; object-fit:cover; border-radius:50%;">
                                    @else
                                        <img src="{{ asset('backend/assets/images/faces/face1.jpg') }}" class="me-2" style="width:30px; height:30px; object-fit:cover; border-radius:50%;">
                                    @endif
                                    {{ $summary['user']->name }}
                                </td>
                                <td>{{ number_format($summary['total_meals'], 1) }}</td>
                                <td>{{ number_format($summary['meal_cost'], 2) }}</td>
                                <td>{{ number_format($summary['per_user_bill'], 2) }}</td>
                                <td>{{ number_format($summary['total_cost'], 2) }}</td>
                                <td>{{ number_format($summary['deposit'], 2) }}</td>
                                <td>
                                    <strong>{{ number_format(abs($summary['balance']), 2) }}</strong>
                                </td>
                                <td>
                                    @if($summary['balance'] > 0)
                                        <label class="badge badge-success">Receivable (পাবে)</label>
                                    @elseif($summary['balance'] < 0)
                                        <label class="badge badge-danger">Payable (দিবে)</label>
                                    @else
                                        <label class="badge badge-secondary">Settled (সমান)</label>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
