<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Program;
use App\Models\EventRegistration;
use Illuminate\Support\Str;

class EventController extends Controller
{
    

    public function index()
    {
        $events = Event::with('program')->orderBy('start_date', 'desc')->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $programs = Program::where('status', 'active')->get();
        return view('admin.events.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable',
            'status' => 'required|in:upcoming,running,finished',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:255',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = '/storage/' . $request->file('photo')->store('events', 'public');
        } elseif ($request->photo_url) {
            $photoPath = $request->photo_url;
        }

        Event::create([
            'program_id' => $request->program_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . rand(100, 999),
            'description' => $request->description,
            'photo' => $photoPath,
            'status' => $request->status,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'location' => $request->location,
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        $programs = Program::where('status', 'active')->get();
        return view('admin.events.edit', compact('event', 'programs'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:upcoming,running,finished',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:255',
        ]);

        $photoPath = $event->photo;
        if ($request->hasFile('photo')) {
            $photoPath = '/storage/' . $request->file('photo')->store('events', 'public');
        } elseif ($request->photo_url) {
            $photoPath = $request->photo_url;
        }

        $event->update([
            'program_id' => $request->program_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . $event->id,
            'description' => $request->description,
            'photo' => $photoPath,
            'status' => $request->status,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'location' => $request->location,
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus.');
    }

    // View registered participants for a specific event
    public function registrations(Event $event)
    {
        $registrations = EventRegistration::where('event_id', $event->id)->orderBy('created_at', 'desc')->get();
        return view('admin.events.registrations', compact('event', 'registrations'));
    }

    // Update registration status (e.g. mark as attended/attended/cancelled)
    public function updateRegistrationStatus(Request $request, $id)
    {
        $reg = EventRegistration::findOrFail($id);
        $request->validate([
            'status' => 'required|in:registered,attended,cancelled',
        ]);

        $reg->update(['status' => $request->status]);
        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
