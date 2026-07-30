<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::all();

        $subscription = Subscription::where('user_id', Auth::id())->first();

        return view('user.plans', compact('plans', 'subscription'));
    }
}
