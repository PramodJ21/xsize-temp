<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\support\Facades\Validator;
use Spatie\Permission\Models\Role;

class MgmtUserController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        // if ($admin->userType === 'admin') {
        //     $users = User::with('parentAdmin')
        //         ->where('userType', 'user')
        //         ->where('parent_id', $admin->id)
        //         ->latest('id')
        //         ->paginate(10);
        // } elseif ($admin->userType === 'superAdmin') {
        //     $users = User::with('parentAdmin')
        //         ->where('userType', 'user')
        //         ->latest('id')
        //         ->paginate(10);
        // }


        if ($admin->userType === 'admin') {
            $users = User::with(['parentAdmin', 'roles']) // eager load roles
                ->where('userType', 'user')
                ->where('parent_id', $admin->id)
                ->latest('id')
                ->paginate(10);
        } elseif ($admin->userType === 'superAdmin') {
            $users = User::with(['parentAdmin', 'roles']) // eager load roles
                ->where('userType', 'user')
                ->latest('id')
                ->paginate(10);
        }

        $roles = Role::where('admin_id', $admin->id)->orderBy('name', 'ASC')->get();
        $hasRoles = $roles->pluck('id');

        // dd($users);
        return view('mgmt.users', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        // dd($request);
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:4',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
        $user = Auth::user();

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->userType = 'user';
        $user->parent_id = $user->id;
        $user->password = Hash::make($request->password);
        $user->save();
        $user->assignRole($request->role);
        return response()->json(['success' => true, 'message' => 'User created successfully!']);
    }

    public function update($id, Request $request)
    {
        $user = User::findOrFail($id);
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
        ];
        if (!empty($request->current_password)) {
            $rules['current_password'] = 'required';
            $rules['password'] = 'required|string|min:4|confirmed';
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        if (!empty($request->current_password) && !Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password does not match.']);
        }
        $user->name = $request->name;
        $user->email = $request->email;
        if (!empty($request->current_password)) {
            $user->password = Hash::make($request->password);
        }
        if (!empty($request->role)) {
            $roles = Role::whereIn('name', $request->role)->where('guard_name', 'admin')->pluck('name')->toArray();
            $user->syncRoles($roles);
        } else {
            $user->syncRoles([]);
        }
        $user->save();

        return redirect()->route('mgmt-users')->with('success', 'User updated successfully.');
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
            return response()->json(['success' => true, 'message' => 'User deleted successfully!']);
        } else {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
    }
}
