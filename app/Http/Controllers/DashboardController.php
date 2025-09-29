<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function adminDashboard(): View
    {
        return view('dashboards.admin');
    }

    public function manajerDashboard(): View
    {
        return view('dashboards.manajer');
    }

    public function stafDashboard(): View
    {
        return view('dashboards.staf');
    }

    public function userDashboard(): View
    {
        return view('dashboards.user');
    }
}
