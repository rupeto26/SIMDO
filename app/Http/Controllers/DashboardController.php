<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $service)
    {
    }

    public function index(Request $request): View
    {
        return view('dashboard.index', [
            'stats' => $this->service->statsFor($request->user()),
            'topProvinsi' => $request->user()->isAdministrator() ? $this->service->topProvinsi() : collect(),
        ]);
    }
}
