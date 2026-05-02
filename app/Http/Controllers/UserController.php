<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Meal;
use App\Models\Bazar;
use App\Models\Deposit;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Hash;
use App\Helpers\Helper;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function($row){
                    if($row->image) {
                        return '<img src="'.asset('storage/'.$row->image).'" width="50" height="50" class="rounded-circle" style="object-fit: cover;">';
                    }
                    return '<img src="'.asset('backend/assets/images/faces/face1.jpg').'" width="50" height="50" class="rounded-circle" style="object-fit: cover;">';
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="/users/'.$row->id.'" class="btn btn-sm btn-gradient-success"><i class="mdi mdi-eye"></i></a>';
                    $btn .= ' <a href="javascript:void(0)" data-id="'.$row->id.'" class="btn btn-sm btn-gradient-info editUser"><i class="mdi mdi-pencil"></i></a>';
                    $btn .= ' <a href="javascript:void(0)" data-id="'.$row->id.'" class="btn btn-sm btn-gradient-danger deleteUser"><i class="mdi mdi-delete"></i></a>';
                    return $btn;
                })
                ->rawColumns(['image', 'action'])
                ->make(true);
        }
        return view('backend.users.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required'
        ]);

        $data = $request->except(['image', 'password']);
        $data['password'] = Hash::make($request->password);

        if ($request->hasFile('image')) {
            $image_name = time() . '_' . $request->file('image')->getClientOriginalName();
            $data['image'] = Helper::fileUploadStorage($request->file('image'), 'users', $image_name);
        }

        User::create($data);

        return response()->json(['success' => 'User saved successfully.']);
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        $monthNum = date('m');
        $year = date('Y');

        // Meal stats this month
        $mealData = Meal::where('user_id', $id)
                        ->whereYear('date', $year)
                        ->whereMonth('date', $monthNum)
                        ->selectRaw('SUM(breakfast) as total_breakfast, SUM(lunch) as total_lunch, SUM(dinner) as total_dinner, SUM(breakfast+lunch+dinner) as total_meals')
                        ->first();

        // Bazar contributions this month
        $totalBazar = Bazar::where('user_id', $id)
                           ->whereYear('date', $year)
                           ->whereMonth('date', $monthNum)
                           ->sum('amount');

        // Deposits this month
        $totalDeposit = Deposit::where('user_id', $id)
                               ->whereYear('date', $year)
                               ->whereMonth('date', $monthNum)
                               ->sum('amount');

        // Overall mess meal rate for this month
        $totalMessMeals = Meal::whereYear('date', $year)
                              ->whereMonth('date', $monthNum)
                              ->selectRaw('SUM(breakfast+lunch+dinner) as total')
                              ->value('total') ?? 0;

        $totalMessBazar = Bazar::whereYear('date', $year)
                               ->whereMonth('date', $monthNum)
                               ->sum('amount');

        $mealRate  = ($totalMessMeals > 0) ? ($totalMessBazar / $totalMessMeals) : 0;
        $mealCost  = ($mealData->total_meals ?? 0) * $mealRate;

        // Recent meals (last 10)
        $recentMeals = Meal::where('user_id', $id)->latest('date')->take(10)->get();

        // Recent bazar (last 10)
        $recentBazars = Bazar::where('user_id', $id)->latest('date')->take(10)->get();

        // Monthly meal history (last 6 months)
        $mealHistory = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = date('m', strtotime("-$i months"));
            $y = date('Y', strtotime("-$i months"));
            $label = date('M Y', strtotime("-$i months"));
            $mealHistory[$label] = Meal::where('user_id', $id)
                                       ->whereYear('date', $y)
                                       ->whereMonth('date', $m)
                                       ->selectRaw('SUM(breakfast+lunch+dinner) as total')
                                       ->value('total') ?? 0;
        }

        return view('backend.users.show', compact(
            'user', 'mealData', 'totalBazar', 'totalDeposit',
            'mealRate', 'mealCost', 'recentMeals', 'recentBazars', 'mealHistory'
        ));
    }

    public function edit($id)
    {
        $user = User::find($id);
        if ($user->image) {
            $user->image_url = asset('storage/' . $user->image);
        }
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);
        
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'role' => 'required'
        ]);

        $data = $request->except(['image', 'password']);
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            if ($user->image) {
                Helper::storageDeleteFile($user->image);
            }
            $image_name = time() . '_' . $request->file('image')->getClientOriginalName();
            $data['image'] = Helper::fileUploadStorage($request->file('image'), 'users', $image_name);
        }

        $user->update($data);

        return response()->json(['success' => 'User updated successfully.']);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if ($user->image) {
            Helper::storageDeleteFile($user->image);
        }
        $user->delete();
        return response()->json(['success' => 'User deleted successfully.']);
    }
}
