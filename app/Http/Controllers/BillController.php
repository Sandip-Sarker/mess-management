<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Traits\HasPermissionCheck;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BillController extends Controller
{
    use HasPermissionCheck;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $canEdit   = $this->userCan('bills.edit');
            $canDelete = $this->userCan('bills.delete');

            $data = Bill::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row) use ($canEdit, $canDelete){
                    return $this->actionButtons([
                        ['icon'=>'mdi-pencil','class'=>'edit','permitted'=>$canEdit,'attrs'=>'href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action edit editBill"'],
                        ['icon'=>'mdi-delete','class'=>'delete','permitted'=>$canDelete,'attrs'=>'href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action delete deleteBill"'],
                    ]);
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('backend.bills.index');
    }

    public function store(Request $request)
    {
        $request->validate(['month_year'=>'required|date_format:Y-m','type'=>'required|string|max:50','amount'=>'required|numeric|min:0','description'=>'nullable|string|max:255']);
        Bill::create($request->all());
        return response()->json(['success' => 'Bill record added successfully.']);
    }

    public function edit($id) { return response()->json(Bill::find($id)); }

    public function update(Request $request, $id)
    {
        $request->validate(['month_year'=>'required|date_format:Y-m','type'=>'required|string|max:50','amount'=>'required|numeric|min:0','description'=>'nullable|string|max:255']);
        Bill::find($id)->update($request->all());
        return response()->json(['success' => 'Bill record updated successfully.']);
    }

    public function destroy($id)
    {
        Bill::find($id)->delete();
        return response()->json(['success' => 'Bill record deleted successfully.']);
    }
}
