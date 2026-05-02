<?php

namespace App\Http\Controllers;

use App\Models\User;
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
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="btn btn-sm btn-gradient-info editUser"><i class="mdi mdi-pencil"></i></a>';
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
