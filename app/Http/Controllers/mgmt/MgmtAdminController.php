<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

class MgmtAdminController extends Controller
{
    public function index()
    {
        $admins = Admin::where('role', 'admin')->latest('id')->paginate(10);
        return view('mgmt.admins', compact('admins'));
    }

}
