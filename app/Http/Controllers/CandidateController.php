<?php

namespace App\Http\Controllers;

use App\Models\Job;

class CandidateController extends Controller
{
    public function index()
    {
        $jobs = Job::where('status', 'active')
            ->latest()
            ->take(3)
            ->get();

        $totalJobs = Job::where('status', 'active')->count();

        return view('candidate.dashboard', compact(
            'jobs',
            'totalJobs'
        ));
    }
}
