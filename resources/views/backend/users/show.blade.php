@extends('backend.master')

@section('title', 'Member Profile - '.$user->name)

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-account-card-details"></i>
        </span> Member Profile
    </h3>
    <nav aria-label="breadcrumb">
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $user->name }}</li>
        </ul>
    </nav>
</div>

<div class="row">
    {{-- Profile Card --}}
    <div class="col-md-4 grid-margin stretch-card">
        <div class="card">
            <div class="card-body text-center p-5">
                @if($user->image)
                    <img src="{{ asset('storage/'.$user->image) }}" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;border:4px solid #b66dff;">
                @else
                    <img src="{{ asset('backend/assets/images/faces/face1.jpg') }}" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;border:4px solid #b66dff;">
                @endif
                <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                <p class="text-muted mb-2">{{ $user->email }}</p>
                <p class="text-muted mb-3">{{ $user->phone ?? 'N/A' }}</p>
                <span class="badge
                    @if($user->role === 'Admin') badge-gradient-danger
                    @elseif($user->role === 'Manager') badge-gradient-warning
                    @else badge-gradient-info
                    @endif px-4 py-2 fs-6">{{ $user->role }}</span>
                <hr class="mt-4">
                <p class="text-muted mb-0"><small>Member since {{ $user->created_at->format('d M, Y') }}</small></p>
            </div>
        </div>
    </div>

    {{-- Stats This Month --}}
    <div class="col-md-8 grid-margin">
        <div class="row">
            <div class="col-md-6 stretch-card grid-margin">
                <div class="card bg-gradient-info card-img-holder text-white">
                    <div class="card-body p-4">
                        <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle">
                        <h5 class="mb-2">Total Meals <i class="mdi mdi-food float-end mdi-24px"></i></h5>
                        <h2 class="mb-3">{{ number_format($mealData->total_meals ?? 0, 1) }}</h2>
                        <small>B: {{ $mealData->total_breakfast ?? 0 }} &nbsp;|&nbsp; L: {{ $mealData->total_lunch ?? 0 }} &nbsp;|&nbsp; D: {{ $mealData->total_dinner ?? 0 }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 stretch-card grid-margin">
                <div class="card bg-gradient-success card-img-holder text-white">
                    <div class="card-body p-4">
                        <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle">
                        <h5 class="mb-2">Meal Cost <i class="mdi mdi-currency-bdt float-end mdi-24px"></i></h5>
                        <h2 class="mb-3">৳ {{ number_format($mealCost, 2) }}</h2>
                        <small>Rate: ৳ {{ number_format($mealRate, 2) }} / meal</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 stretch-card grid-margin">
                <div class="card bg-gradient-danger card-img-holder text-white">
                    <div class="card-body p-4">
                        <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle">
                        <h5 class="mb-2">Bazar Done <i class="mdi mdi-cart float-end mdi-24px"></i></h5>
                        <h2 class="mb-3">৳ {{ number_format($totalBazar, 2) }}</h2>
                        <small>Market expense this month</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 stretch-card grid-margin">
                <div class="card bg-gradient-primary card-img-holder text-white">
                    <div class="card-body p-4">
                        <img src="{{ asset('backend/assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle">
                        <h5 class="mb-2">Cash Deposited <i class="mdi mdi-cash-multiple float-end mdi-24px"></i></h5>
                        <h2 class="mb-3">৳ {{ number_format($totalDeposit, 2) }}</h2>
                        <small>Balance: ৳ {{ number_format($totalDeposit - $mealCost, 2) }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============ CURRENT STANDING (Running Balance) ============ --}}
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="card-title mb-4">
                    <i class="mdi mdi-calculator text-primary me-2"></i>
                    চলতি হিসাব — {{ date('F Y') }}
                    <small class="text-muted fs-6 fw-normal ms-2">(Current Standing)</small>
                </h4>

                <div class="row align-items-center">
                    {{-- Step 1: Meal Rate --}}
                    <div class="col-md-3 text-center mb-3 mb-md-0">
                        <div class="p-3 rounded" style="background: rgba(182,109,255,0.08); border: 2px dashed #b66dff;">
                            <p class="text-muted mb-1 small">মোট মেস বাজার ÷ মোট মেস মিল</p>
                            <h5 class="fw-bold text-primary mb-0">
                                ৳ {{ number_format($mealRate, 2) }} <span class="fs-6 fw-normal text-muted">/ meal</span>
                            </h5>
                            <p class="text-success small mt-1 mb-0"><i class="mdi mdi-tag"></i> Current Meal Rate</p>
                        </div>
                    </div>

                    <div class="col-md-1 text-center">
                        <h3 class="text-muted mb-0">✕</h3>
                    </div>

                    {{-- Step 2: User's Meal Count --}}
                    <div class="col-md-2 text-center mb-3 mb-md-0">
                        <div class="p-3 rounded" style="background: rgba(25,135,84,0.08); border: 2px dashed #198754;">
                            <p class="text-muted mb-1 small">আমার মোট মিল</p>
                            <h5 class="fw-bold text-success mb-0">{{ number_format($mealData->total_meals ?? 0, 1) }}</h5>
                            <p class="text-success small mt-1 mb-0"><i class="mdi mdi-food"></i> Total Meals Eaten</p>
                        </div>
                    </div>

                    <div class="col-md-1 text-center">
                        <h3 class="text-muted mb-0">=</h3>
                    </div>

                    {{-- Step 3: Meal Cost --}}
                    <div class="col-md-2 text-center mb-3 mb-md-0">
                        <div class="p-3 rounded" style="background: rgba(220,53,69,0.08); border: 2px dashed #dc3545;">
                            <p class="text-muted mb-1 small">মিলের মোট খরচ</p>
                            <h5 class="fw-bold text-danger mb-0">৳ {{ number_format($mealCost, 2) }}</h5>
                            <p class="text-danger small mt-1 mb-0"><i class="mdi mdi-cash"></i> My Meal Cost</p>
                        </div>
                    </div>

                    <div class="col-md-1 text-center">
                        <h3 class="text-muted mb-0">→</h3>
                    </div>

                    {{-- Step 4: Final Balance --}}
                    @php $balance = $totalDeposit - $mealCost; @endphp
                    <div class="col-md-2 text-center">
                        <div class="p-3 rounded {{ $balance >= 0 ? '' : '' }}"
                             style="background: {{ $balance >= 0 ? 'rgba(25,135,84,0.12)' : 'rgba(220,53,69,0.12)' }}; border: 2px solid {{ $balance >= 0 ? '#198754' : '#dc3545' }};">
                            <p class="text-muted mb-1 small">জমা − মিল খরচ</p>
                            <h4 class="fw-bold mb-0 {{ $balance >= 0 ? 'text-success' : 'text-danger' }}">
                                ৳ {{ number_format(abs($balance), 2) }}
                            </h4>
                            @if($balance > 0)
                                <p class="text-success small mt-1 mb-0 fw-bold"><i class="mdi mdi-arrow-up-bold"></i> পাবে (Receivable)</p>
                            @elseif($balance < 0)
                                <p class="text-danger small mt-1 mb-0 fw-bold"><i class="mdi mdi-arrow-down-bold"></i> দিবে (Payable)</p>
                            @else
                                <p class="text-secondary small mt-1 mb-0 fw-bold"><i class="mdi mdi-check-bold"></i> সমান (Settled)</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Progress bar showing meal cost vs deposit --}}
                <div class="mt-4">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Meal Cost Consumed</small>
                        <small class="text-muted">৳ {{ number_format($mealCost, 2) }} / ৳ {{ number_format($totalDeposit ?: $mealCost, 2) }} Deposited</small>
                    </div>
                    @php
                        $pct = $totalDeposit > 0 ? min(100, ($mealCost / $totalDeposit) * 100) : 100;
                        $barColor = $pct >= 100 ? 'bg-danger' : ($pct >= 75 ? 'bg-warning' : 'bg-success');
                    @endphp
                    <div class="progress" style="height: 12px; border-radius: 8px;">
                        <div class="progress-bar {{ $barColor }}" role="progressbar"
                             style="width: {{ $pct }}%; border-radius: 8px;"
                             aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                    <small class="text-muted mt-1 d-block text-end">{{ number_format($pct, 1) }}% of deposit used</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- 6-month meal chart --}}
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Meal History (Last 6 Months)</h4>
                <canvas id="mealHistoryChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Recent Meals --}}
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Recent Meal Entries</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Breakfast</th>
                                <th>Lunch</th>
                                <th>Dinner</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentMeals as $meal)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($meal->date)->format('d M') }}</td>
                                <td>{{ $meal->breakfast }}</td>
                                <td>{{ $meal->lunch }}</td>
                                <td>{{ $meal->dinner }}</td>
                                <td><strong>{{ $meal->breakfast + $meal->lunch + $meal->dinner }}</strong></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted">No meal records this month.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Bazar --}}
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Recent Bazar Contributions</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount (৳)</th>
                                <th>Items</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBazars as $bazar)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($bazar->date)->format('d M, Y') }}</td>
                                <td>৳ {{ number_format($bazar->amount, 2) }}</td>
                                <td>{{ $bazar->description ?? '—' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted">No bazar records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('mealHistoryChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($mealHistory)) !!},
            datasets: [{
                label: 'Total Meals',
                data: {!! json_encode(array_values($mealHistory)) !!},
                backgroundColor: 'rgba(182, 109, 255, 0.5)',
                borderColor: 'rgba(182, 109, 255, 1)',
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection
