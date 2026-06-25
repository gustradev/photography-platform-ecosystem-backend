<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\CalendarEntry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\DB;

class CalendarController extends Controller
{
    public function index(Request $request): Response
    {
        $calendarEntries = CalendarEntry::where('photographer_id', $request->user()->photographerProfile->id)
            ->get();

        return Inertia::render('Partner/Calendar', compact('calendarEntries'));
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'is_booked' => 'boolean',
            'is_blocked' => 'boolean',
            'booking_id' => 'nullable|exists:bookings,id',
            'notes' => 'nullable|string',
        ]);

        $entry = CalendarEntry::updateOrCreate(
            [
                'photographer_id' => $request->user()->photographerProfile->id,
                'date' => $validated['date'],
            ],
            $validated
        );

        return response()->json($entry);
    }
}