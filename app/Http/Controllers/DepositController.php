<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\User;
use App\Traits\HasPermissionCheck;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DepositController extends Controller
{
    use HasPermissionCheck;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $canEdit   = $this->userCan('deposits.edit');
            $canDelete = $this->userCan('deposits.delete');

            $data = Deposit::with('user')->latest('date')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user_name', fn($row) => $row->user?->name ?? 'N/A')
                ->addColumn('action', function($row) use ($canEdit, $canDelete){
                    return $this->actionButtons([
                        ['icon'=>'mdi-pencil','class'=>'edit','permitted'=>$canEdit,'attrs'=>'href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action edit editDeposit"'],
                        ['icon'=>'mdi-delete','class'=>'delete','permitted'=>$canDelete,'attrs'=>'href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action delete deleteDeposit"'],
                    ]);
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $users = User::all();
        return view('backend.deposits.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate(['user_id'=>'required|exists:users,id','date'=>'required|date','amount'=>'required|numeric|min:1']);
        Deposit::create($request->all());
        return response()->json(['success' => 'Deposit added successfully.']);
    }

    public function edit($id) { return response()->json(Deposit::find($id)); }

    public function update(Request $request, $id)
    {
        $request->validate(['user_id'=>'required|exists:users,id','date'=>'required|date','amount'=>'required|numeric|min:1']);
        Deposit::find($id)->update($request->all());
        return response()->json(['success' => 'Deposit updated successfully.']);
    }

    public function destroy($id)
    {
        Deposit::find($id)->delete();
        return response()->json(['success' => 'Deposit deleted successfully.']);
    }
}
