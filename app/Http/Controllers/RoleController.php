<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\support\Facades\Validator;



class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        // dd($user);

        if ($user->userType === 'admin') {
            $roles = Role::where('admin_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }
        if ($user->userType === 'superAdmin') {
            $roles = Role::where('admin_id', $user->id)
                ->where('name', '!=', 'superAdmin')
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }
        $permission = Permission::orderBy('name', 'ASC')->get();
        //  dd($roles);
        // $roles = Role::where('admin_id' )->orderBy('created_at', 'desc')->paginate(10);
        return view('roles.index', compact('roles', 'permission'));
    }


    public function create()
    {
        $user = Auth::user();
        $permission = Permission::orderBy('name', 'ASC')->get();
        // dd($permission);
        return view('roles.create', compact('permission'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:roles,name',
        ]);
        $user = Auth::user();
        // // Only allow admins to create roles
        // if ($user->userType !== 'admin') {
        //     abort(403, 'Only admins can create roles.');
        // }
        // dd($request);
        if ($validator->passes()) {
            $role = Role::create([
                'name' => $request->name,
                'admin_id' => $user->id,
            ]);

            if (!empty($request->permission)) {
                foreach ($request->permission as $key => $name) {
                    $role->givePermissionTo($name);
                }
            }
            return redirect()->back()->with('success', 'Roles created successfully.');
        } else {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('success', false);
        }
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $permission = Permission::orderBy('name', 'ASC')->get();
        $hasPermissions = $role->permissions->pluck('name');
        // dd($permissions);
        return view('roles.edit', compact('role', 'permission', 'hasPermissions'));

    }
    public function update($id, Request $request)
    {
        $role = Role::findOrFail($id);
        if (!$role) {
            return redirect()->back()->with('error', 'Roles not found.');
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles,name,' . $id . '|min:3',
        ]);
        if ($validator->passes()) {
            $role->name = $request->name;
            $role->save();
            if (!empty($request->permission)) {
                $role->syncPermissions($request->permission);
            } else {
                $role->syncPermissions([]);
            }
            return redirect()->route('roles')->with('success', 'Roles updated successfully.');
        } else {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('success', false);
        }
    }

    public function delete(Request $request)
    {
        $Validator = Validator::make($request->all(), [
            'id' => 'required|exists:roles,id',
        ]);

        if ($Validator->passes()) {
            $role = Role::find($request->id);
            $role->delete();
            return response()->json(['success' => true, 'message' => 'role deleted successfully!']);
        } else {
            return response()->json(['success' => false, 'errors' => $Validator->errors()]);
        }
    }
}
