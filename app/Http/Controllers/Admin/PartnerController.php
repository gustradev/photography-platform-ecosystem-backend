<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotographerProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PartnerController extends Controller
{
    public function index(Request $request): Response
    {
        $partners = PhotographerProfile::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Admin/Partners/Index', compact('partners'));
    }

    public function show(PhotographerProfile $partner): Response
    {
        $partner->load(['user', 'packages', 'coverageAreas', 'bookings.client']);

        return Inertia::render('Admin/Partners/Show', compact('partner'));
    }

    public function verify(Request $request, PhotographerProfile $partner): \Illuminate\Http\JsonResponse
    {
        $partner->update([
            'is_verified' => true,
            'verified_by' => $request->user()->id,
        ]);

        return response()->json(['success' => true]);
    }

    public function reject(Request $request, PhotographerProfile $partner): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'notes' => 'required|string',
        ]);

        $partner->update([
            'is_verified' => false,
            'verification_notes' => $validated['notes'],
            'verified_by' => $request->user()->id,
        ]);

        return response()->json(['success' => true]);
    }
}