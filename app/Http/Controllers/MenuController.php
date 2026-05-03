<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Traits\HasPermissionCheck;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MenuController extends Controller
{
    use HasPermissionCheck;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $canEdit   = $this->userCan('menus.edit');
            $canDelete = $this->userCan('menus.delete');

            $data = Menu::latest('date')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row) use ($canEdit, $canDelete){
                    return $this->actionButtons([
                        ['icon'=>'mdi-pencil','class'=>'edit','permitted'=>$canEdit,'attrs'=>'href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action edit editMenu"'],
                        ['icon'=>'mdi-delete','class'=>'delete','permitted'=>$canDelete,'attrs'=>'href="javascript:void(0)" data-id="'.$row->id.'" class="btn-action delete deleteMenu"'],
                    ]);
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('backend.menus.index');
    }

    public function store(Request $request)
    {
        $request->validate(['date'=>'required|date|unique:menus,date','breakfast'=>'nullable|string|max:255','lunch'=>'nullable|string|max:255','dinner'=>'nullable|string|max:255']);
        Menu::create($request->all());
        return response()->json(['success' => 'Daily menu added successfully.']);
    }

    public function edit($id) { return response()->json(Menu::find($id)); }

    public function update(Request $request, $id)
    {
        $request->validate(['date'=>'required|date|unique:menus,date,'.$id,'breakfast'=>'nullable|string|max:255','lunch'=>'nullable|string|max:255','dinner'=>'nullable|string|max:255']);
        Menu::find($id)->update($request->all());
        return response()->json(['success' => 'Daily menu updated successfully.']);
    }

    public function destroy($id)
    {
        Menu::find($id)->delete();
        return response()->json(['success' => 'Menu deleted successfully.']);
    }
}
