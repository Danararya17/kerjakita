<?php

namespace App\Http\Controllers;

use App\Models\Job;

class HomeController extends Controller
{
    public function index()
    {
        $jobs = Job::where('status', 'active')
                    ->latest()
                    ->get();

        return view('welcome', compact('jobs'));
    }

    public function show(Job $job)
    {
        abort_unless($job->status === 'active', 404);

        return view('detail-lowongan', compact('job'));
    }
}
