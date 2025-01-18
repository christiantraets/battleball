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

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {

        if (!empty($request->input('email_check'))) {
            return redirect()->back()->withErrors(['spam' => 'Spam detected.']);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'creator' => 'required|string|max:255',
        ]);

        $imagePath = $request->file('image')->store('', 'uploads');
        $imageName = basename($imagePath);

        Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'image' => $imageName,
            'creator' => $request->creator,
            'is_approved' => false,
        ]);

        return redirect()->route('events.index')->with('success', 'Thank you! Event submitted for approval.');

    }

}
