<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    private const BASE_CURRENCY = 'VND';
    private const CACHE_KEY = 'exchange_rates_vnd';
    private const CACHE_TTL = 86400; // 24 hours

    private array $supportedCurrencies = ['VND', 'USD', 'EUR', 'JPY', 'KRW', 'CNY', 'THB'];

    private array $symbols = [
        'VND' => '₫',
        'USD' => '$',
        'EUR' => '€',
        'JPY' => '¥',
        'KRW' => '₩',
        'CNY' => '¥',
        'THB' => '฿',
    ];

    public function getRates(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            try {
                $apiKey = config('services.exchange_rate.key');
                $url = config('services.exchange_rate.url', 'https://api.exchangerate-api.com/v4/latest/VND');

                $response = Http::timeout(5)->get($url);

                if ($response->successful()) {
                    $data = $response->json();
                    $rates = $data['rates'] ?? [];

                    // Filter only supported currencies
                    return array_filter($rates, fn($key) => in_array($key, $this->supportedCurrencies), ARRAY_FILTER_USE_KEY);
                }
            } catch (\Exception $e) {
                Log::warning('Exchange rate API failed: ' . $e->getMessage());
            }

            // Fallback rates (approximate, June 2025)
            return [
                'VND' => 1,
                'USD' => 0.000039,
                'EUR' => 0.000036,
                'JPY' => 0.0059,
                'KRW' => 0.054,
                'CNY' => 0.00028,
                'THB' => 0.0014,
            ];
        });
    }

    public function convert(float $vndAmount, string $toCurrency): string
    {
        if ($toCurrency === 'VND') {
            return $this->format($vndAmount, 'VND');
        }

        $rates = $this->getRates();
        $rate = $rates[$toCurrency] ?? 1;
        $converted = $vndAmount * $rate;

        return $this->format($converted, $toCurrency);
    }

    public function format(float $amount, string $currency): string
    {
        $symbol = $this->symbols[$currency] ?? $currency;

        return match($currency) {
            'VND' => number_format($amount, 0, ',', '.') . ' ₫',
            'JPY', 'KRW' => $symbol . number_format($amount, 0),
            default => $symbol . number_format($amount, 2),
        };
    }

    public function getSupportedCurrencies(): array
    {
        return $this->supportedCurrencies;
    }

    public function getSymbols(): array
    {
        return $this->symbols;
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
