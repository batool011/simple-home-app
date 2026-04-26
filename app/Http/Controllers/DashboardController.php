<?php

namespace App\Http\Controllers;

use App\Contracts\DashboardServiceInterface;

class DashboardController extends Controller
{
    public function __construct(private DashboardServiceInterface $dashboardService)
    {
    
    }

    public function index()
    {
        return view('dashboard', $this->dashboardService->getDashboardData());
    }
}
