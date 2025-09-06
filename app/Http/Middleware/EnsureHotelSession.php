<?php

namespace App\Http\Middleware;

use App\Models\Hotel;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureHotelSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if ($user && !session()->has('hotelId')) {
            if (trim(strtolower($user->userType)) === 'user') {
                $hotelIds = explode(',', $user->hotelIds ?? '');
                $firstHotelId = $hotelIds[0] ?? null;

                if ($firstHotelId) {
                    $hotel = Hotel::where('isVisible', 1)
                        ->where('hotelId', $firstHotelId)
                        ->where('adminId', $user->parent_id)
                        ->first();
                    if ($hotel) {
                        session([
                            'hotelId' => $hotel->hotelId,
                            'hotelName' => $hotel->hotelName,
                            'licenceNo' => $hotel->licenceNo,
                            'editDays' => $user->editDays ?? null,
                        ]);
                    }
                }
            } elseif ($user->userType === 'admin') {
                $hotel = Hotel::where('isVisible', 1)->where('adminId', $user->id)->first();
                if ($hotel) {
                    session([
                        'hotelId' => $hotel->hotelId,
                        'hotelName' => $hotel->hotelName,
                        'licenceNo' => $hotel->licenceNo,
                    ]);
                }
            }
        }

        return $next($request);
    }
}
