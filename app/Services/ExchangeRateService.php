<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Fetches live exchange rates from open.er-api.com and caches the result.
 * Used by the dashboard currency widget. No API key required for the free tier.
 *
 * Endpoint: https://open.er-api.com/v6/latest/{BASE}
 */
class ExchangeRateService
{
    protected string $base;
    protected string $url;
    protected int $ttl;

    /** Currencies surfaced on the dashboard widget. */
    public const DISPLAY_CURRENCIES = ['USD', 'EUR', 'GBP', 'INR'];

    public function __construct()
    {
        $this->base = config('services.exchange_rate.base', 'INR');
        $this->url  = rtrim(config('services.exchange_rate.url'), '/');
        $this->ttl  = (int) config('services.exchange_rate.cache_ttl', 3600);
    }

    /**
     * Return rates for the display currencies relative to the base currency.
     *
     * @return array{base:string,updated_at:?string,rates:array<string,float>,error:?string}
     */
    public function getDashboardRates(): array
    {
        $cacheKey = "exchange_rates:{$this->base}";

        return Cache::remember($cacheKey, $this->ttl, function () {
            return $this->fetch();
        });
    }

    public function forget(): void
    {
        Cache::forget("exchange_rates:{$this->base}");
    }

    protected function fetch(): array
    {
        try {
            $response = Http::timeout(8)
                ->retry(2, 200)
                ->get("{$this->url}/{$this->base}");

            if ($response->failed()) {
                return $this->fallback('HTTP '.$response->status());
            }

            $payload = $response->json();

            if (($payload['result'] ?? null) !== 'success') {
                return $this->fallback($payload['error-type'] ?? 'unknown_error');
            }

            $allRates = $payload['rates'] ?? [];
            $rates = [];

            foreach (self::DISPLAY_CURRENCIES as $code) {
                if (isset($allRates[$code])) {
                    $rates[$code] = round((float) $allRates[$code], 4);
                }
            }

            return [
                'base'       => $this->base,
                'updated_at' => $payload['time_last_update_utc'] ?? null,
                'rates'      => $rates,
                'error'      => null,
            ];
        } catch (\Throwable $e) {
            Log::warning('Exchange rate fetch failed: '.$e->getMessage());

            return $this->fallback($e->getMessage());
        }
    }

    protected function fallback(string $error): array
    {
        return [
            'base'       => $this->base,
            'updated_at' => null,
            'rates'      => [],
            'error'      => $error,
        ];
    }
}
