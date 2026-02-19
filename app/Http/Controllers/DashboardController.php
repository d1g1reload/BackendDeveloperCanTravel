<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['bus','route'])
                   ->where('departure_time', '>=', now())
                   ->orderBy('departure_time', 'asc')
                   ->get();

        return view('dashboard', compact('schedules'));
    }
}
