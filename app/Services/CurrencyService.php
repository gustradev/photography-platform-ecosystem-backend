<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CurrencyService
{
    protected float $usdToIdrRate;

    public function __construct()
    {
        $this->usdToIdrRate = Cache::remember('usd_to_idr', 3600, fn() => $this->fetchRates()['USD_IDR']);
    }

    public function convert(float $amount, string $from, string $to): float
    {
        $rates = $this->fetchRates();

        if ($from === 'USD' && $to === 'IDR') {
            return $amount * $rates['USD_IDR'];
        }

        if ($from === 'IDR' && $to === 'USD') {
            return $amount / $rates['USD_IDR'];
        }

        return $amount;
    }

    public function format(float $amount, string $currency = 'IDR'): string
    {
        if ($currency === 'IDR') {
            return 'Rp ' . number_format($amount, 0, ',', '.');
        }

        if ($currency === 'USD') {
            return '$ ' . number_format($amount, 2);
        }

        return number_format($amount, 2);
    }

    public function fetchRates(): array
    {
        $response = Http::get('https://api.exchangerate-api.com/v4/latest/USD');

        if ($response->successful()) {
            return [
                'USD_IDR' => $response->json('rates.IDR') ?? 15000,
            ];
        }

        return ['USD_IDR' => 15000];
    }
}