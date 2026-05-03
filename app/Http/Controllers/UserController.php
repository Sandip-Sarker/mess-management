<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Meal;
use App\Models\Bazar;
use App\Models\Deposit;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Helper;

class UserController extends Controller
{
    private function userCan(string $permission): bool
    {
        $user = Auth::user();
        return $user->role === 'Admin' || RolePermission::roleHas($user->role, $permission);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::latest()->get();
            $canEdit   = $this->userCan('users.edit');
            $canDelete = $this->userCan('users.delete');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function($row){
                    $src = $row->image
                        ? asset('storage/'.$row->image)
                        : asset('backend/assets/images/faces/face1.jpg');
                    return '<img src="'.$src.'" width="42" height="42" class="rounded-circle" style="object-fit:cover;border:2px solid #b66dff;">';
                })
                ->addColumn('role_badge', function($row){
                    $map = ['Admin'=>'badge-admin','Manager'=>'badge-manager','Member'=>'badge-member'];
                    $cls = $map[$row->role] ?? 'badge-member';
                    return '<span class="role-badge '.$cls.'">'.$row->role.'</span>';
                })
                ->addColumn('action', function($row) use ($canEdit, $canDelete){
                    $btn = '<div class="d-flex gap-1">';
                    $btn .= '<a href="/users/'.$row->id.'" class="btn-action view" title="View Profile"><i class="mdi mdi-eye"></i></a>';
                    if ($canEdit) {
                        $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action edit editUser" title="Edit"><i class="mdi mdi-pencil"></i></a>';
                    } else {
                        $btn .= '<button class="btn-action edit" disabled title="No permission" style="opacity:.4;cursor:not-allowed;"><i class="mdi mdi-pencil"></i></button>';
                    }
                    if ($canDelete) {
                        $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action delete deleteUser" title="Delete"><i class="mdi mdi-delete"></i></a>';
                    } else {
                        $btn .= '<button class="btn-action delete" disabled title="No permission" style="opacity:.4;cursor:not-allowed;"><i class="mdi mdi-delete"></i></button>';
                    }
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['image', 'role_badge', 'action'])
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

        $mealData = Meal::where('user_id', $id)
                        ->whereYear('date', $year)->whereMonth('date', $monthNum)
                        ->selectRaw('SUM(breakfast) as total_breakfast, SUM(lunch) as total_lunch, SUM(dinner) as total_dinner, SUM(breakfast+lunch+dinner) as total_meals')
                        ->first();

        $totalBazar = Bazar::where('user_id', $id)->whereYear('date', $year)->whereMonth('date', $monthNum)->sum('amount');
        $totalDeposit = Deposit::where('user_id', $id)->whereYear('date', $year)->whereMonth('date', $monthNum)->sum('amount');

        $totalMessMeals = Meal::whereYear('date', $year)->whereMonth('date', $monthNum)->selectRaw('SUM(breakfast+lunch+dinner) as total')->value('total') ?? 0;
        $totalMessBazar = Bazar::whereYear('date', $year)->whereMonth('date', $monthNum)->sum('amount');

        $mealRate  = ($totalMessMeals > 0) ? ($totalMessBazar / $totalMessMeals) : 0;
        $mealCost  = ($mealData->total_meals ?? 0) * $mealRate;

        $recentMeals  = Meal::where('user_id', $id)->latest('date')->take(10)->get();
        $recentBazars = Bazar::where('user_id', $id)->latest('date')->take(10)->get();

        $mealHistory = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = date('m', strtotime("-$i months"));
            $y = date('Y', strtotime("-$i months"));
            $label = date('M Y', strtotime("-$i months"));
            $mealHistory[$label] = Meal::where('user_id', $id)->whereYear('date', $y)->whereMonth('date', $m)->selectRaw('SUM(breakfast+lunch+dinner) as total')->value('total') ?? 0;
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
            if ($user->image) Helper::storageDeleteFile($user->image);
            $image_name = time() . '_' . $request->file('image')->getClientOriginalName();
            $data['image'] = Helper::fileUploadStorage($request->file('image'), 'users', $image_name);
        }

        $user->update($data);
        return response()->json(['success' => 'User updated successfully.']);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if ($user->image) Helper::storageDeleteFile($user->image);
        $user->delete();
        return response()->json(['success' => 'User deleted successfully.']);
    }
}
