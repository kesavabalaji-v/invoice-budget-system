<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Services\ExchangeRateService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboard,
        private readonly ExchangeRateService $exchangeRates,
    ) {
    }

    public function index(): View
    {
        return view('dashboard.index', [
            'metrics'   => $this->dashboard->metrics(),
            'charts'    => $this->dashboard->charts(),
            'rates'     => $this->exchangeRates->getDashboardRates(),
            'chartYear' => now()->year,
        ]);
    }
}
