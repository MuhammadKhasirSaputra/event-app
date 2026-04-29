<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        // Semua events untuk kalender (format JSON-friendly)
        $calendarEvents = Event::all()->map(function ($event) {
            return [
                'id'                  => $event->id,
                'name'                => $event->name,
                'event_date'          => $event->event_date->format('Y-m-d'),
                'event_date_formatted'=> $event->event_date->translatedFormat('d F Y'),
                'start_time'          => substr($event->start_time, 0, 5),
                'end_time'            => substr($event->end_time, 0, 5),
                'location'            => $event->location,
                'category'            => $event->category,
                'status'              => $event->status,
                'max_participants'    => $event->max_participants,
                'approved_bookings'   => $event->approvedBookingsCount(),
                'url'                 => route('events.show', $event),
            ];
        });

        // Acara mendatang (status Akan Datang atau Aktif, urut terdekat)
        $upcomingEvents = Event::whereIn('status', ['Akan Datang', 'Aktif'])
            ->orderBy('event_date')
            ->take(6)
            ->get();

        // Ringkasan per kategori
        $categorySummary = Event::selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        return view('calendar.index', compact(
            'calendarEvents', 'upcomingEvents', 'categorySummary'
        ));
    }
}