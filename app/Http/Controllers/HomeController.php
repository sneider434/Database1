<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\Registration;

class HomeController extends Controller
{
    public function index()
    {
        $activeEvents    = Event::where('status', 1)->count();
        $inactiveEvents  = Event::where('status', 0)->count();

        $activeAttendees   = Attendee::where('status', 1)->count();
        $inactiveAttendees = Attendee::where('status', 0)->count();

        $totalRegistrations = Registration::whereHas('event', fn ($q) => $q->where('status', 1))
            ->whereHas('attendee', fn ($q) => $q->where('status', 1))
            ->count();

        $upcomingEvents = Event::where('status', 1)
            ->where('start_date', '>=', now())
            ->count();

        return view('home', compact(
            'activeEvents',
            'inactiveEvents',
            'activeAttendees',
            'inactiveAttendees',
            'totalRegistrations',
            'upcomingEvents'
        ));
    }
}
