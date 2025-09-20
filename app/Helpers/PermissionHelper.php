<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('canAccessMenu')) {
    function canAccessMenu(string $permission = null): bool
    {
        $user = Auth::user();
        // dd($user);
        // dd($user->getRoleNames());
        // dd($user->getAllPermissions()->pluck('name')->toArray());
        // dd($user->getAllRoles()->pluck('name')->toArray());

        if (!$user) {
            return false;
        }

        if ($user->userType === 'superAdmin') {
            return true;
        }
        if ($user->userType === 'admin') {
            return session()->has('hotelId');
        }

        if ($user->userType === 'user' && $permission) {
            // dd($user->can($permission));
            return $user->can($permission);
        }

        // Default: deny
        return false;
    }
}
