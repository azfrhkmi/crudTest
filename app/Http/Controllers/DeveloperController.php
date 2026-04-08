<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SiteSetting;

class DeveloperController extends Controller
{
    public function index()
    {
        $users = User::all();
        $adText = SiteSetting::firstOrCreate(['key' => 'homepage_ad_text'], ['value' => 'Welcome to the Nike Business System.']);
        return view('developer.dashboard', compact('users', 'adText'));
    }

    public function updateAd(Request $request)
    {
        $request->validate([
            'ad_text' => 'required|string',
        ]);
        
        SiteSetting::updateOrCreate(['key' => 'homepage_ad_text'], ['value' => $request->ad_text]);
        return back()->with('success', 'Ad text updated successfully!');
    }

    public function auditLogs()
    {
        $logs = \App\Models\ActivityLog::with('user')->orderBy('created_at', 'desc')->get();
        return view('developer.audit', compact('logs'));
    }
}
