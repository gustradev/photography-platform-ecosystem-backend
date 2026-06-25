<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class VerifyWhatsAppController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/VerifyWhatsApp');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        $cachedCode = Cache::get('whatsapp_otp_' . $user->id);

        if (!$cachedCode || $cachedCode !== $request->code) {
            throw ValidationException::withMessages([
                'code' => __('Invalid verification code'),
            ]);
        }

        $user->update([
            'whatsapp_verified_at' => now(),
        ]);

        Cache::forget('whatsapp_otp_' . $user->id);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}