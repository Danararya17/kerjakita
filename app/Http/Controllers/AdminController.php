<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $totalJobs = Job::count();

        $activeJobs = Job::where('status', 'active')->count();

        $totalCandidates = User::where('role', 'candidate')->count();

        $recentJobs = Job::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalJobs',
            'activeJobs',
            'totalCandidates',
            'recentJobs'
        ));
    }
}
