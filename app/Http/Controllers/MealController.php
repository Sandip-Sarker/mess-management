<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\User;
use App\Traits\HasPermissionCheck;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MealController extends Controller
{
    use HasPermissionCheck;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $canEdit   = $this->userCan('meals.edit');
            $canDelete = $this->userCan('meals.delete');

            $data = Meal::with('user')->latest('date')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user_name', fn($row) => $row->user?->name ?? 'N/A')
                ->addColumn('total', fn($row) => $row->breakfast + $row->lunch + $row->dinner)
                ->addColumn('action', function($row) use ($canEdit, $canDelete){
                    return $this->actionButtons([
                        ['icon'=>'mdi-pencil','class'=>'edit','permitted'=>$canEdit,'attrs'=>'href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action edit editMeal"'],
                        ['icon'=>'mdi-delete','class'=>'delete','permitted'=>$canDelete,'attrs'=>'href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action delete deleteMeal"'],
                    ]);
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
            'user_id'   => 'required|exists:users,id',
            'date'      => 'required|date',
            'breakfast' => 'required|numeric|min:0',
            'lunch'     => 'required|numeric|min:0',
            'dinner'    => 'required|numeric|min:0',
        ]);

        $exists = Meal::where('user_id', $request->user_id)->where('date', $request->date)->first();
        if ($exists) return response()->json(['errors' => ['date' => ['A meal entry already exists for this user on this date.']]], 422);

        Meal::create($request->all());
        return response()->json(['success' => 'Meal record added successfully.']);
    }

    public function edit($id)
    {
        return response()->json(Meal::find($id));
    }

    public function update(Request $request, $id)
    {
        $meal = Meal::find($id);
        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'date'      => 'required|date',
            'breakfast' => 'required|numeric|min:0',
            'lunch'     => 'required|numeric|min:0',
            'dinner'    => 'required|numeric|min:0',
        ]);

        $exists = Meal::where('user_id', $request->user_id)->where('date', $request->date)->where('id', '!=', $id)->first();
        if ($exists) return response()->json(['errors' => ['date' => ['A meal entry already exists for this user on this date.']]], 422);

        $meal->update($request->all());
        return response()->json(['success' => 'Meal record updated successfully.']);
    }

    public function destroy($id)
    {
        Meal::find($id)->delete();
        return response()->json(['success' => 'Meal record deleted successfully.']);
    }
}
