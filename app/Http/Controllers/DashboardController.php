<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEvents = Event::count();
        $totalParticipants = Booking::where('status', 'Disetujui')->count();
        $activeBookings = Booking::where('status', 'Menunggu')->count();
        $totalRevenue = Booking::where('status', 'Disetujui')->sum('price');

        // Monthly trend data (last 6 months)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyData[] = [
                'month' => $month->format('M'),
                'bookings' => Booking::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        }

        // Category distribution
        $categories = Event::selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $recentEvents = Event::latest()->take(5)->get();

        return view('dashboard.dashboard', compact(
            'totalEvents', 'totalParticipants', 'activeBookings',
            'totalRevenue', 'monthlyData', 'categories', 'recentEvents'
        ));
    }
}