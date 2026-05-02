<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Meal;
use App\Models\Bazar;
use App\Models\Bill;
use App\Models\Deposit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $monthNum = date('m');
        $year = date('Y');

        // Total Members
        $totalMembers = User::count();

        // Total Meals Current Month
        $totalMeals = Meal::whereYear('date', $year)
                          ->whereMonth('date', $monthNum)
                          ->selectRaw('SUM(breakfast + lunch + dinner) as total')
                          ->value('total') ?? 0;

        // Total Bazar Current Month
        $totalBazar = Bazar::whereYear('date', $year)
                           ->whereMonth('date', $monthNum)
                           ->sum('amount');

        // Total Deposit Current Month
        $totalDeposit = Deposit::whereYear('date', $year)
                               ->whereMonth('date', $monthNum)
                               ->sum('amount');

        // Meal Chart Data (Last 7 Days)
        $last7Days = collect(range(6, 0))->map(function($days) {
            return date('Y-m-d', strtotime("-$days days"));
        });

        $chartDates = [];
        $chartMeals = [];

        foreach ($last7Days as $date) {
            $chartDates[] = date('d M', strtotime($date));
            $chartMeals[] = Meal::where('date', $date)
                                ->selectRaw('SUM(breakfast + lunch + dinner) as total')
                                ->value('total') ?? 0;
        }

        return view('backend.layout.dashboard.index', compact(
            'totalMembers', 'totalMeals', 'totalBazar', 'totalDeposit', 'chartDates', 'chartMeals'
        ));
    }
}
