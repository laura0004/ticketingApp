<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        // Load the event with its relationships
        $event->load(['kategori', 'tikets']);

        // Task 4.5: Mengambil Event Terkait (Kategori sama, di masa depan, max 4, selain event ini)
        $relatedEvents = Event::where('kategori_id', $event->kategori_id)
            ->where('id', '!=', $event->id) // Supaya event ini tidak merekomendasikan dirinya sendiri
            ->where('tanggal_waktu', '>', now()) // Hanya event upcoming
            ->take(4) // Maksimal 4 event
            ->get();

        return view('events.show', [
            'event' => $event,
            'relatedEvents' => $relatedEvents, // Kita kirim variabel ini ke view public
        ]);
    }
}