<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $name = $request->string('name')->trim()->toString();
        $date = $request->string('date')->trim()->toString();
        $events = Event::where('status', 'active')
            ->filter($name, $date)
            ->latest()
            ->paginate(9)
            ->withQueryString();
        $eventOptions = Event::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['name', 'event_date'])
            ->unique('name')
            ->values();
        $dateOptions = Event::query()
            ->where('status', 'active')
            ->select('event_date')
            ->orderBy('event_date')
            ->get()
            ->map(fn ($event) => [
                'value' => $event->event_date->format('Y-m-d'),
                'label' => $event->event_date->locale('id')->translatedFormat('l, d F Y'),
            ])
            ->unique('value')
            ->values();

        return view('user.events.index', compact('events', 'name', 'date', 'eventOptions', 'dateOptions'));
    }

    public function show(Event $event)
    {
        $event->load(['ticketCategories' => function ($query) {
            $query->whereIn('status', ['active', 'sold_out']);
        }]);

        return view('user.events.show', compact('event'));
    }
}
