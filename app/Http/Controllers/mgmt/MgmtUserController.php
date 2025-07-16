<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

class MgmtUserController extends Controller
{
    public function index()
    {
        $users = Admin::where('role', 'user')->latest('id')->paginate(10);
        return view('mgmt.users', compact('users'));
    }
}
