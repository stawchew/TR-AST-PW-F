<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Ticket;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'pending'     => Ticket::where('status', 'pending')->count(),
            'verified'    => Ticket::where('status', 'verified')->count(),
            'completed'   => Ticket::where('status', 'completed')->count(),
            'rejected'    => Ticket::where('status', 'rejected')->count(),
            'revenue'     => Ticket::whereIn('status', ['verified', 'completed'])->sum('total_price'),
        ];

        // Jadwal kursi menipis (<= 5) dan belum lewat
        $lowSeats = Schedule::with('route')
            ->where('available_seats', '<=', 5)
            ->where('departure_at', '>=', now())
            ->orderBy('available_seats')
            ->limit(5)
            ->get();

        $latestTickets = Ticket::with(['user', 'schedule.route'])->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'lowSeats', 'latestTickets'));
    }
}