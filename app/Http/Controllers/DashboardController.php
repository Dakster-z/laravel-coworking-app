<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $reservationsToday = Reservation::whereDate('starts_at', $today)->count();
        $roomsTotal = Room::count();
        $now = Carbon::now();
        $roomsReservedNow = Reservation::where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now)
            ->distinct()
            ->count('room_id');
        $roomsAvailableNow = max(0, $roomsTotal - $roomsReservedNow);

        return view('dashboard', compact('reservationsToday', 'roomsAvailableNow', 'roomsTotal'));
    }
}
