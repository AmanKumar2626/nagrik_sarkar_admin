<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Analytics extends Controller
{
  public function index()
  {
    return view('content.dashboard.dash');
  }

    public function dashboards()
  {
    return view('content.dashboard.dashboards-analytics');
  }
}
