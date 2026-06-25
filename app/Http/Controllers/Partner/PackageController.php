<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PackageController extends Controller
{
    public function index(Request $request): Response
    {
        $packages = Package::where('photographer_id', $request->user()->photographerProfile->id)
            ->orderBy('display_order')
            ->get();

        return Inertia::render('Partner/Packages/Index', compact('packages'));
    }

    public function create(): Response
    {
        return Inertia::render('Partner/Packages/Create');
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_idr' => 'required|numeric|min:0',
            'duration_hours' => 'required|numeric|min:1',
            'highlights' => 'nullable|array',
            'includes' => 'nullable|array',
            'exclusions' => 'nullable|array',
            'is_negotiable' => 'boolean',
            'min_price_idr' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'cover_image_url' => 'nullable|string',
            'gallery_images' => 'nullable|array',
        ]);

        $request->user()->photographerProfile->packages()->create($validated);

        return redirect()->route('partner.packages.index')->with('success', 'Package created');
    }

    public function edit(Package $package): Response
    {
        if ($package->photographer_id !== request()->user()->photographerProfile->id) {
            abort(403);
        }

        return Inertia::render('Partner/Packages/Edit', compact('package'));
    }

    public function update(Request $request, Package $package): \Illuminate\Http\RedirectResponse
    {
        if ($package->photographer_id !== $request->user()->photographerProfile->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_idr' => 'required|numeric|min:0',
            'duration_hours' => 'required|numeric|min:1',
            'highlights' => 'nullable|array',
            'includes' => 'nullable|array',
            'exclusions' => 'nullable|array',
            'is_negotiable' => 'boolean',
            'min_price_idr' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'cover_image_url' => 'nullable|string',
            'gallery_images' => 'nullable|array',
        ]);

        $package->update($validated);

        return redirect()->route('partner.packages.index')->with('success', 'Package updated');
    }

    public function destroy(Request $request, Package $package): \Illuminate\Http\JsonResponse
    {
        if ($package->photographer_id !== $request->user()->photographerProfile->id) {
            abort(403);
        }

        $package->delete();

        return response()->json(['success' => true]);
    }
}