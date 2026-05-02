@extends('backend.master')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-home"></i>
        </span> Mess Management Dashboard
    </h3>
</div>
<div class="row">
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-danger card-img-holder text-white">
            <div class="card-body p-4">
                <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Total Members <i class="mdi mdi-account-multiple mdi-24px float-end"></i>
                </h4>
                <h2 class="mb-5">{{ $totalMembers }}</h2>
                <h6 class="card-text">Active members in mess</h6>
            </div>
        </div>
    </div>
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-info card-img-holder text-white">
            <div class="card-body p-4">
                <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Meals This Month <i class="mdi mdi-food mdi-24px float-end"></i>
                </h4>
                <h2 class="mb-5">{{ number_format($totalMeals, 1) }}</h2>
                <h6 class="card-text">Total meals consumed</h6>
            </div>
        </div>
    </div>
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-success card-img-holder text-white">
            <div class="card-body p-4">
                <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Market Expense <i class="mdi mdi-cart mdi-24px float-end"></i>
                </h4>
                <h2 class="mb-5">৳ {{ number_format($totalBazar, 2) }}</h2>
                <h6 class="card-text">Total bazar this month</h6>
            </div>
        </div>
    </div>
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-primary card-img-holder text-white">
            <div class="card-body p-4">
                <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Total Deposits <i class="mdi mdi-cash-multiple mdi-24px float-end"></i>
                </h4>
                <h2 class="mb-5">৳ {{ number_format($totalDeposit, 2) }}</h2>
                <h6 class="card-text">Cash collected this month</h6>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Daily Meal Statistics (Last 7 Days)</h4>
                <canvas id="mealChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('mealChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartDates) !!},
            datasets: [{
                label: 'Total Meals',
                data: {!! json_encode($chartMeals) !!},
                backgroundColor: 'rgba(182, 109, 255, 0.5)',
                borderColor: 'rgba(182, 109, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection
