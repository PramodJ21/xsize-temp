<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $user = Auth::guard("admin")->user();
        $currentSessionId = session()->getId();
        $sessions = DB::table('sessions')
            ->where('user_id', Auth::guard('admin')->id())
            ->get();

        return view('userProfile', compact('user', 'sessions', 'currentSessionId'));
        // return view('userProfile', compact('user'));
    }
    public function destroySession($id, Request $request)
    {
        DB::table('sessions')
            ->where('id', $id)
            ->where('user_id', Auth::guard('admin')->id())
            ->delete();

        return redirect()->route('userProfile')->with('success', 'Session logged out successfully.');
    }
}
