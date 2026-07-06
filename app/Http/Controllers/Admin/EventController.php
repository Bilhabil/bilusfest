<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Repositories\EventRepository;
use Illuminate\Http\Request;

class EventController extends Controller
{
    protected EventRepository $eventRepository;

    public function __construct(EventRepository $eventRepository)
    {
        $this->eventRepository = $eventRepository;
    }

    public function index(Request $request)
    {
        $name = $request->string('name')->trim()->toString();
        $date = $request->string('date')->trim()->toString();
        $events = $this->eventRepository->getAll($name, $date);
        $eventOptions = Event::query()
            ->orderBy('name')
            ->get(['name', 'event_date'])
            ->unique('name')
            ->values();
        $dateOptions = Event::query()
            ->select('event_date')
            ->orderBy('event_date')
            ->get()
            ->map(fn ($event) => [
                'value' => $event->event_date->format('Y-m-d'),
                'label' => $event->event_date->locale('id')->translatedFormat('l, d F Y'),
            ])
            ->unique('value')
            ->values();

        return view('admin.events.index', compact('events', 'name', 'date', 'eventOptions', 'dateOptions'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(EventRequest $request)
    {
        $this->eventRepository->store($request->validated());

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $this->eventRepository->update($event, $request->validated());

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $this->eventRepository->delete($event);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus.');
    }
}
