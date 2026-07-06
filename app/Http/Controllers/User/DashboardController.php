<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $name = $request->string('name')->trim()->toString();
        $date = $request->string('date')->trim()->toString();

        $totalOrders = Order::where('user_id', auth()->id())->count();

        $successOrders = Order::where('user_id', auth()->id())
            ->where('status', 'success')
            ->count();

        $myTickets = Ticket::whereHas('orderDetail.order', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->count();

        $activeEvents = Event::where('status', 'active');

        $latestEvents = (clone $activeEvents)
            ->filter($name, $date)
            ->latest()
            ->limit(3)
            ->get();

        $eventOptions = (clone $activeEvents)
            ->orderBy('name')
            ->get(['id', 'name', 'event_date']);
        $eventOptions = $eventOptions->unique('name')->values();

        $dateOptions = (clone $activeEvents)
            ->select('event_date')
            ->orderBy('event_date')
            ->get()
            ->map(fn ($event) => [
                'value' => $event->event_date->format('Y-m-d'),
                'label' => $event->event_date->locale('id')->translatedFormat('l, d F Y'),
            ])
            ->unique('value')
            ->values();

        return view('user.dashboard', compact(
            'totalOrders',
            'successOrders',
            'myTickets',
            'latestEvents',
            'eventOptions',
            'dateOptions',
            'name',
            'date'
        ));
    }
}
