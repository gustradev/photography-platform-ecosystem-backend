<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Message;
use App\Services\ChatSecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    public function __invoke(Request $request, Booking $booking)
    {
        $messages = $booking->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function store(Request $request, ChatSecurityService $chatSecurity, Booking $booking)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:5000',
            'attachments' => 'nullable|array',
            'attachments.*' => 'url',
        ]);

        $scanResult = $chatSecurity->scanMessage($validated['content']);

        $message = $booking->messages()->create([
            'sender_id' => $request->user()->id,
            'sender_type' => 'user',
            'content' => $validated['content'],
            'attachment_urls' => $validated['attachments'] ?? [],
            'content_scanned' => true,
            'scan_result' => $scanResult,
            'contains_pii' => $scanResult['contains_pii'] ?? false,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $message->load('sender');

        return response()->json($message);
    }
}