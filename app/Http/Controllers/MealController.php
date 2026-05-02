<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MealController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Meal::with('user')->latest('date')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user_name', function($row){
                    return $row->user ? $row->user->name : 'N/A';
                })
                ->addColumn('total', function($row){
                    return $row->breakfast + $row->lunch + $row->dinner;
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="btn btn-sm btn-gradient-info editMeal"><i class="mdi mdi-pencil"></i></a>';
                    $btn .= ' <a href="javascript:void(0)" data-id="'.$row->id.'" class="btn btn-sm btn-gradient-danger deleteMeal"><i class="mdi mdi-delete"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        $users = User::all();
        return view('backend.meals.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'breakfast' => 'required|numeric|min:0',
            'lunch' => 'required|numeric|min:0',
            'dinner' => 'required|numeric|min:0',
        ]);

        // Check if meal already exists for this user on this date
        $exists = Meal::where('user_id', $request->user_id)
                      ->where('date', $request->date)
                      ->first();

        if ($exists) {
            return response()->json(['errors' => ['date' => ['A meal entry already exists for this user on this date.']]], 422);
        }

        Meal::create($request->all());

        return response()->json(['success' => 'Meal record added successfully.']);
    }

    public function edit($id)
    {
        $meal = Meal::find($id);
        return response()->json($meal);
    }

    public function update(Request $request, $id)
    {
        $meal = Meal::find($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'breakfast' => 'required|numeric|min:0',
            'lunch' => 'required|numeric|min:0',
            'dinner' => 'required|numeric|min:0',
        ]);

        // Check uniqueness excluding current record
        $exists = Meal::where('user_id', $request->user_id)
                      ->where('date', $request->date)
                      ->where('id', '!=', $id)
                      ->first();

        if ($exists) {
            return response()->json(['errors' => ['date' => ['A meal entry already exists for this user on this date.']]], 422);
        }

        $meal->update($request->all());

        return response()->json(['success' => 'Meal record updated successfully.']);
    }

    public function destroy($id)
    {
        Meal::find($id)->delete();
        return response()->json(['success' => 'Meal record deleted successfully.']);
    }
}
