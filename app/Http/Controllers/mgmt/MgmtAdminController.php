<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\support\Facades\Validator;


class MgmtAdminController extends Controller
{
    public function index()
    {
        $admins = Admin::where('userType', 'admin')->latest('id')->paginate(10);
        $roles = Role::where('name', 'admin')->orderBy('name', 'ASC')->get();
        $hasRoles = $roles->pluck('name');

        return view('mgmt.admins', compact('admins', 'roles', 'hasRoles'));
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:4',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
        $user = Auth::user();

        $admin = new Admin();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->userType = 'admin';
        $admin->parent_id = $user->id;
        $admin->password = Hash::make($request->password);
        $admin->save();
        $admin->assignRole('admin');
        return response()->json(['success' => true, 'message' => 'admin created successfully!']);
    }

    public function update($id, Request $request)
    {
        $admin = Admin::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'current_password' => 'required',
            'password' => 'required|string|min:4|confirmed',
        ]);
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->password = Hash::make($request->password); // match with form input
        $admin->save();

        return redirect()->route('mgmt-admins')->with('success', 'Admin updated successfully.');
    }

    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:users,id',
        ]);

        if ($validator->passes()) {
            $admin = Admin::find($request->id);
            $admin->isVisible = 0;
            $admin->save();
            return response()->json(['success' => true, 'message' => 'Admin deleted successfully!']);
        } else {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
    }
}
