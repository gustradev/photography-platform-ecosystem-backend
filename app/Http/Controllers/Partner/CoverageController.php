<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\CoverageArea;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CoverageController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $coverageAreas = CoverageArea::where('photographer_id', $request->user()->photographerProfile->id)
            ->get();

        return Inertia::render('Partner/Coverage', compact('coverageAreas'));
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'area_name' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius_km' => 'nullable|numeric|min:1',
            'travel_fee_idr' => 'nullable|numeric|min:0',
        ]);

        $coverage = CoverageArea::create(array_merge(
            $validated,
            ['photographer_id' => $request->user()->photographerProfile->id]
        ));

        return response()->json($coverage);
    }

    public function update(Request $request, CoverageArea $coverage): \Illuminate\Http\JsonResponse
    {
        if ($coverage->photographer_id !== $request->user()->photographerProfile->id) {
            abort(403);
        }

        $validated = $request->validate([
            'area_name' => 'sometimes|required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius_km' => 'nullable|numeric|min:1',
            'travel_fee_idr' => 'nullable|numeric|min:0',
        ]);

        $coverage->update($validated);

        return response()->json($coverage);
    }

    public function destroy(Request $request, CoverageArea $coverage): \Illuminate\Http\JsonResponse
    {
        if ($coverage->photographer_id !== $request->user()->photographerProfile->id) {
            abort(403);
        }

        $coverage->delete();

        return response()->json(['success' => true]);
    }
}