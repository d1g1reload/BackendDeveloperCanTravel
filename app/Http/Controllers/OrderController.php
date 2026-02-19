<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Schedule;

class OrderController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['schedule.bus', 'schedule.route'])
                    ->where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();
        return view('orders.index', compact('bookings'));
    }

    public function create(Schedule $schedule)
    {
        return view('orders.create', compact('schedule'));
    }

    public function store(Request $request, Schedule $schedule)
    {
        $bookingCode = 'CAN-' . strtoupper(mt_rand(100000, 999999));

        Booking::create([
            'user_id'       => Auth::id(),
            'schedule_id'   => $schedule->id,
            'booking_code'  => $bookingCode,
            'booking_date'  => now()->toDateString(),
            'price'         => $schedule->price,
            'status'        => 'pending',
        ]);

        return redirect()->route('orders.index')->with('success', 'Booking berhasil! Kode: ' . $bookingCode);
    }
}
