<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function index(): View
    {
        $recentOrders = Order::where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact('recentOrders'));
    }
}
