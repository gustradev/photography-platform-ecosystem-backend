<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EscrowAccount;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EscrowController extends Controller
{
    public function index(Request $request): Response
    {
        $escrows = EscrowAccount::with(['booking.client', 'booking.photographer.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Admin/Escrows/Index', compact('escrows'));
    }

    public function show(EscrowAccount $escrow): Response
    {
        $escrow->load(['booking.client', 'booking.photographer.user', 'transactions']);

        return Inertia::render('Admin/Escrows/Show', compact('escrow'));
    }

    public function release(EscrowAccount $escrow): \Illuminate\Http\JsonResponse
    {
        \App\Events\EscrowReleased::dispatch($escrow);

        return response()->json(['success' => true]);
    }

    public function refund(EscrowAccount $escrow): \Illuminate\Http\JsonResponse
    {
        \App\Events\EscrowRefunded::dispatch($escrow);

        return response()->json(['success' => true]);
    }
}