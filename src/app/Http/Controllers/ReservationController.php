<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('event')->latest()->paginate(10);
        return view('reservations.index', compact('reservations'));
    }

    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name'        => 'required|max:50',
            'email'       => 'required|email',
            'people'      => 'required|integer|min:1|max:10',
            'reserved_at' => 'required|date',
        ]);

        $event->reservations()->create($validated);

        return redirect()->route('reservations.index')->with('success', '予約しました');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', '予約をキャンセルしました');
    }
}