<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CurrencyService;
use Illuminate\Http\JsonResponse;

class ExchangeRateController extends Controller
{
    public function __construct(private readonly CurrencyService $currencyService) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'base' => 'VND',
            'rates' => $this->currencyService->getRates(),
            'symbols' => $this->currencyService->getSymbols(),
        ])->header('Cache-Control', 'public, max-age=86400');
    }
}
