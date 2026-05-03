<?php

namespace App\Http\Controllers;

use App\Models\Bazar;
use App\Models\User;
use App\Traits\HasPermissionCheck;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BazarController extends Controller
{
    use HasPermissionCheck;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $canEdit   = $this->userCan('bazars.edit');
            $canDelete = $this->userCan('bazars.delete');

            $data = Bazar::with('user')->latest('date')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user_name', fn($row) => $row->user?->name ?? 'N/A')
                ->addColumn('action', function($row) use ($canEdit, $canDelete){
                    return $this->actionButtons([
                        ['icon'=>'mdi-pencil','class'=>'edit','permitted'=>$canEdit,'attrs'=>'href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action edit editBazar"'],
                        ['icon'=>'mdi-delete','class'=>'delete','permitted'=>$canDelete,'attrs'=>'href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action delete deleteBazar"'],
                    ]);
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $users = User::all();
        return view('backend.bazars.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate(['user_id'=>'required|exists:users,id','date'=>'required|date','amount'=>'required|numeric|min:1','description'=>'nullable|string|max:255']);
        Bazar::create($request->all());
        return response()->json(['success' => 'Bazar record added successfully.']);
    }

    public function edit($id) { return response()->json(Bazar::find($id)); }

    public function update(Request $request, $id)
    {
        $request->validate(['user_id'=>'required|exists:users,id','date'=>'required|date','amount'=>'required|numeric|min:1','description'=>'nullable|string|max:255']);
        Bazar::find($id)->update($request->all());
        return response()->json(['success' => 'Bazar record updated successfully.']);
    }

    public function destroy($id)
    {
        Bazar::find($id)->delete();
        return response()->json(['success' => 'Bazar record deleted successfully.']);
    }
}
