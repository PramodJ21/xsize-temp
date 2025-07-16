<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{

    public function index()
    {
        $user = Auth::guard("admin")->user();
        $currentSessionId = session()->getId();
        $sessions = DB::table('sessions')
            ->where('user_id', Auth::guard('admin')->id())
            ->get();

        // dd(Auth::guard('admin')->id());
        return view('Profile.adminProfile', compact('user', 'sessions', 'currentSessionId'));
    }
    public function update(Request $request)
    {
        // $user = Auth::user();
        $authUser = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $authUser->id,
        ]);
        $user = Admin::findOrFail($authUser->id);
        $user->update($request->only('name', 'email'));
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        // $user = Auth::user();
        $authUser = Auth::user();
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:4|confirmed',
        ]);
        $user = Admin::findOrFail($authUser->id);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }
        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->back()->with('success', 'Password updated successfully.');
    }

    public function destroy(Request $request)
    {
        // $user = Auth::user();
        $authUser = Auth::user();
        $request->validate([
            'password' => 'required',
        ]);
        $user = Admin::findOrFail($authUser->id);
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password is incorrect']);
        }
        $user->isVisible = 0;
        $user->save();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Account deactivated successfully.');
    }

    public function destroySession($id, Request $request)
    {
        DB::table('sessions')
            ->where('id', $id)
            ->where('user_id', Auth::guard('admin')->id())
            ->delete();

        return redirect()->route('adminProfile')->with('success', 'Session logged out successfully.');
    }

}
