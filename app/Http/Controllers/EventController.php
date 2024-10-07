<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{

    public function index()
    {
        // Get all events by using the Event model and order by start date
        $events = Event::orderBy('start_date')->get();
        return view('events.index', compact('events'));
    }

    public function show(string $id)
    {
        $event = Event::where('id', $id)->firstOrFail();
        return view('events.show', compact('event'));
    }

}
