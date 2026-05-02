<?php

namespace App\Http\Controllers;

use App\Models\Bazar;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BazarController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Bazar::with('user')->latest('date')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user_name', function($row){
                    return $row->user ? $row->user->name : 'N/A';
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="btn btn-sm btn-gradient-info editBazar"><i class="mdi mdi-pencil"></i></a>';
                    $btn .= ' <a href="javascript:void(0)" data-id="'.$row->id.'" class="btn btn-sm btn-gradient-danger deleteBazar"><i class="mdi mdi-delete"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        $users = User::all();
        return view('backend.bazars.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        Bazar::create($request->all());

        return response()->json(['success' => 'Bazar record added successfully.']);
    }

    public function edit($id)
    {
        $bazar = Bazar::find($id);
        return response()->json($bazar);
    }

    public function update(Request $request, $id)
    {
        $bazar = Bazar::find($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        $bazar->update($request->all());

        return response()->json(['success' => 'Bazar record updated successfully.']);
    }

    public function destroy($id)
    {
        Bazar::find($id)->delete();
        return response()->json(['success' => 'Bazar record deleted successfully.']);
    }
}
