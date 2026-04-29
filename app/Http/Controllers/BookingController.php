<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('event');

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('ticket_code', 'like', '%' . $request->search . '%')
                  ->orWhere('participant_name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('event', function ($eq) use ($request) {
                      $eq->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        $totalBookings = Booking::count();
        $approved      = Booking::where('status', 'Disetujui')->count();
        $pending       = Booking::where('status', 'Menunggu')->count();
        $rejected      = Booking::where('status', 'Ditolak')->count();

        return view('bookings.index', compact(
            'bookings', 'totalBookings', 'approved', 'pending', 'rejected'
        ));
    }

    public function create()
    {
        $events = Event::orderBy('event_date', 'desc')->get();
        return view('bookings.create', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id'          => 'required|exists:events,id',
            'participant_name'  => 'required|string',
            'participant_email' => 'required|email',
            'participant_phone' => 'required|string',
            'ticket_type'       => 'required|in:Reguler,VIP',
        ]);

        $event = Event::findOrFail($request->event_id);
        $price = $request->ticket_type === 'VIP'
            ? $event->ticket_price_vip
            : $event->ticket_price_regular;

        Booking::create([
            'ticket_code'       => Booking::generateTicketCode(),
            'event_id'          => $request->event_id,
            'participant_name'  => $request->participant_name,
            'participant_email' => $request->participant_email,
            'participant_phone' => $request->participant_phone,
            'ticket_type'       => $request->ticket_type,
            'price'             => $price,
            'status'            => 'Menunggu',
            'booking_date'      => now()->toDateString(),
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Pemesanan berhasil ditambahkan!');
    }
    public function show(Booking $booking)
{
    $booking->load('event');  // ← pastikan ini ada
    return view('bookings.show', compact('booking'));
}

    public function approve(Booking $booking)
    {
        $booking->update(['status' => 'Disetujui']);
        return back()->with('success', 'Pemesanan berhasil disetujui!');
    }

    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'Ditolak']);
        return back()->with('success', 'Pemesanan berhasil ditolak!');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Pemesanan berhasil dihapus!');
    }

    public function ticket(Booking $booking)
{
    return view('tickets.ticket-pdf', compact('booking'));
}
}