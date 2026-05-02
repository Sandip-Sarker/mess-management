<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BillController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Bill::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="btn btn-sm btn-gradient-info editBill"><i class="mdi mdi-pencil"></i></a>';
                    $btn .= ' <a href="javascript:void(0)" data-id="'.$row->id.'" class="btn btn-sm btn-gradient-danger deleteBill"><i class="mdi mdi-delete"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('backend.bills.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'month_year' => 'required|date_format:Y-m',
            'type' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        Bill::create($request->all());

        return response()->json(['success' => 'Bill record added successfully.']);
    }

    public function edit($id)
    {
        $bill = Bill::find($id);
        return response()->json($bill);
    }

    public function update(Request $request, $id)
    {
        $bill = Bill::find($id);

        $request->validate([
            'month_year' => 'required|date_format:Y-m',
            'type' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        $bill->update($request->all());

        return response()->json(['success' => 'Bill record updated successfully.']);
    }

    public function destroy($id)
    {
        Bill::find($id)->delete();
        return response()->json(['success' => 'Bill record deleted successfully.']);
    }
}
