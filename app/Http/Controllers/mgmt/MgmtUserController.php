<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class MgmtUserController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:manage users|view users')->only('index');
        $this->middleware('permission:manage users|create users')->only('store');
        $this->middleware('permission:manage users|edit users')->only('update');
        $this->middleware('permission:manage users|delete users')->only('delete');
    }
    public function index()
    {
        $admin = Auth::user();
        if ($admin->userType === 'admin') {
            $users = User::with(['parentAdmin', 'roles'])
                ->where('userType', 'user')
                ->where('parent_id', $admin->id)
                ->latest('id')
                ->paginate(10);
        } elseif ($admin->userType === 'superAdmin') {
            $users = User::with(['parentAdmin', 'roles'])
                ->where('userType', 'user')
                ->latest('id')
                ->paginate(10);
        }

        $roles = Role::where('admin_id', $admin->id)->orderBy('name', 'ASC')->get();
        $hasRoles = $roles->pluck('id');
        return view('mgmt.users.index', compact('users', 'roles'));
    }


    public function create()
    {
        $admin = Auth::user();
        $roles = Role::where('admin_id', $admin->id)->orderBy('name', 'ASC')->get();

        $hasRoles = $roles->pluck('id');
        $admins = Admin::where('userType', 'admin')->get();
        if ($admin->userType === 'admin') {
            $hotels = Hotel::where('adminId', $admin->id)->where('isVisible', 1)->select('hotelId', 'hotelName')->get();
        } elseif ($admin->userType === 'superAdmin') {
            $hotels = Hotel::where('isVisible', 1)->select('hotelId', 'hotelName')->get();
        }
        $permissions = Permission::all();
        $groupedPermissions = [
            'page' => [],
            'report' => []
        ];
        foreach ($permissions as $permission) {
            $parts = explode('.', $permission->name);
            if (count($parts) >= 2) {
                [$type, $name] = $parts;
                if (isset($groupedPermissions[$type])) {
                    $groupedPermissions[$type][] = [
                        'id' => $permission->id,
                        'name' => $name
                    ];
                }
            }
        }

        return view('mgmt.users.create', compact('admins', 'roles', 'groupedPermissions', 'hotels'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'adminId' => 'required|integer',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:4',
            'editDays' => 'nullable|string',
            'hotels' => 'required|array',
            'permissions' => 'nullable|array',
            'role' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->userType = 'user';
        $user->parent_id = $request->adminId;
        $user->password = Hash::make($request->password);
        $user->hotelIds = implode(',', $request->hotels);
        $user->editDays = $request->editDays;

        $user->save();
        if ($request->filled('role')) {
            $user->assignRole($request->role);
        }

        if ($request->filled('permissions')) {
            $permissionIds = $request->permissions;
            $user->permissions()->sync($permissionIds);
        }
        return redirect()->route('mgmt-users')->with('success', 'User created successfully.');
    }


    public function edit($id)
    {
        $admin = Auth::user();
        $user = User::with(['roles', 'permissions'])
            ->where('userType', 'user')
            ->where('id', $id)
            ->firstOrFail();
        $roles = Role::where('admin_id', $admin->id)
            ->orderBy('name', 'ASC')
            ->get();
        if ($admin->userType === 'admin') {
            $hotels = Hotel::where('adminId', $admin->id)->where('isVisible', 1)->select('hotelId', 'hotelName')->get();
        } elseif ($admin->userType === 'superAdmin') {
            $hotels = Hotel::where('isVisible', 1)->select('hotelId', 'hotelName')->get();
        }
        $permissions = Permission::all();
        $groupedPermissions = [
            'page' => [],
            'report' => []
        ];

        foreach ($permissions as $permission) {
            $parts = explode('.', $permission->name);
            if (count($parts) >= 2) {
                [$type, $name] = $parts;
                if (isset($groupedPermissions[$type])) {
                    $groupedPermissions[$type][] = [
                        'id' => $permission->id,
                        'name' => $name
                    ];
                }
            }
        }
        return view('mgmt.users.edit', compact('user', 'roles', 'groupedPermissions', 'hotels'));
    }

    public function update($id, Request $request)
    {
        $user = User::findOrFail($id);
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'hotels' => 'required|array',
            'permissions' => 'nullable|array',
            'role' => 'nullable|array',
            'editDays' => 'nullable|string',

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

        $user->hotelIds = implode(',', $request->hotels);
        $user->editDays = $request->editDays;

        if (!empty($request->current_password)) {
            $user->password = Hash::make($request->password);
        }

        if (!empty($request->role)) {
            $roles = Role::whereIn('name', $request->role)
                ->where('guard_name', 'admin')
                ->pluck('name')
                ->toArray();
            $user->syncRoles($roles);
        } else {
            $user->syncRoles([]);
        }

        if (!empty($request->permissions)) {
            $user->permissions()->sync($request->permissions);
        } else {
            $user->permissions()->sync([]);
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
