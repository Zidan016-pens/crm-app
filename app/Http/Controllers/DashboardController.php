<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Interaction;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'total_customers' => Customer::count(),
                'total_interactions' => Interaction::count(),
                'total_followup' => Interaction::where('is_followup', true)->count(),
                'recent_customers' => Customer::latest()->take(5)->get(['id', 'name', 'email']),
                'recent_interactions' => Interaction::latest()->with('customer')->take(5)->get(),
            ]
        ]);
    }
}
