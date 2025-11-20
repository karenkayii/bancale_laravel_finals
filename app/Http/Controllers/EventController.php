<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('date')->paginate(8);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateEvent($request);
        Event::create($data);

        return redirect()->route('events.index')->with('success', 'Event listed successfully.');
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $event->update($this->validateEvent($request));

        return redirect()->route('events.index')->with('success', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event removed.');
    }

    protected function validateEvent(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'location' => 'required|string|max:150',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);
    }
}
