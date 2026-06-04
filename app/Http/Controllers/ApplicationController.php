<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use Illuminate\Support\Facades\File;

use Auth;

class ApplicationController extends Controller
{
    public function new()
    {
        // $role = Auth::user()->role;

        // $applications = Application::where('status', 'new')
        //     ->where('current_level', $role)
        //     ->latest()
        //     ->get();
    $path = resource_path('data/application.json');
    if (!File::exists($path)) {
        abort(404, 'JSON file not found');
    }

    $json = File::get($path);
    $data = json_decode($json, true);

    $applications = collect($data['applications'])
        ->where('status', 'new')
        ->values();
        return view('content.applications.new', compact('applications'));

    }

    public function pending()
    {
        // $role = Auth::user()->role;

        // $applications = Application::where('status', 'pending')
        //     ->where('current_level', $role)
        //     ->latest()
        //     ->get();

        $path = resource_path('data/application.json');
    if (!File::exists($path)) {
        abort(404, 'JSON file not found');
    }

    $json = File::get($path);
    $data = json_decode($json, true);

    $applications = collect($data['applications'])
        ->where('status', 'pending')
        ->values();

        return view('content.applications.pending', compact('applications'));
    }

    public function approved()
    {
        // $role = Auth::user()->role;

        // $applications = Application::where('status', 'approved')
        //     ->where('current_level', $role)
        //     ->latest()
        //     ->get();

        $path = resource_path('data/application.json');
    if (!File::exists($path)) {
        abort(404, 'JSON file not found');
    }

    $json = File::get($path);
    $data = json_decode($json, true);

    $applications = collect($data['applications'])
        ->where('status', 'approved')
        ->values();

        return view('content.applications.approved', compact('applications'));
    }

    public function rejected()
    {
        // $role = Auth::user()->role;

        // $applications = Application::where('status', 'rejected')
        //     ->where('current_level', $role)
        //     ->latest()
        //     ->get();


        $path = resource_path('data/application.json');
    if (!File::exists($path)) {
        abort(404, 'JSON file not found');
    }

    $json = File::get($path);
    $data = json_decode($json, true);

    $applications = collect($data['applications'])
        ->where('status', 'rejected')
        ->values();

        return view('content.applications.rejected', compact('applications'));
    }
}
