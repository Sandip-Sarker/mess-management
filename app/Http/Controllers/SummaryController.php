<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Meal;
use App\Models\Bazar;
use App\Models\Bill;
use App\Models\Deposit;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    public function index(Request $request)
    {
        // Default to current month if not provided
        $month = $request->input('month', date('Y-m'));
        $year = date('Y', strtotime($month));
        $monthNum = date('m', strtotime($month));

        // 1. Total Bazar
        $totalBazar = Bazar::whereYear('date', $year)
                           ->whereMonth('date', $monthNum)
                           ->sum('amount');

        // 2. Total Meals Overall
        $totalMealsOverall = Meal::whereYear('date', $year)
                                 ->whereMonth('date', $monthNum)
                                 ->selectRaw('SUM(breakfast + lunch + dinner) as total')
                                 ->value('total') ?? 0;

        // 3. Meal Rate
        $mealRate = $totalMealsOverall > 0 ? ($totalBazar / $totalMealsOverall) : 0;

        // 4. Total Bills
        $totalBills = Bill::where('month_year', $month)->sum('amount');

        // 5. Calculate Per User Data
        $users = User::all();
        $totalUsers = $users->count();
        $perUserBill = $totalUsers > 0 ? ($totalBills / $totalUsers) : 0;

        $userSummaries = [];

        foreach ($users as $user) {
            // User's total meals
            $userMeals = Meal::where('user_id', $user->id)
                             ->whereYear('date', $year)
                             ->whereMonth('date', $monthNum)
                             ->selectRaw('SUM(breakfast + lunch + dinner) as total')
                             ->value('total') ?? 0;

            // User's total meal cost
            $userMealCost = $userMeals * $mealRate;

            // User's Total Deposit (Cash Given)
            $userDeposit = Deposit::where('user_id', $user->id)
                                ->whereYear('date', $year)
                                ->whereMonth('date', $monthNum)
                                ->sum('amount');

            // Final User Cost
            $totalCost = $userMealCost + $perUserBill;

            // Net Balance (Positive = User Gets Back, Negative = User Owes)
            $netBalance = $userDeposit - $totalCost;

            $userSummaries[] = [
                'user' => $user,
                'total_meals' => $userMeals,
                'meal_cost' => $userMealCost,
                'per_user_bill' => $perUserBill,
                'total_cost' => $totalCost,
                'deposit' => $userDeposit,
                'balance' => $netBalance
            ];
        }

        return view('backend.summary.index', compact(
            'month', 'totalBazar', 'totalMealsOverall', 'mealRate', 'totalBills', 'perUserBill', 'userSummaries'
        ));
    }
}
