<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'candidate') {
            abort(403);
        }

        $candidate = Auth::user()->candidateProfile;

        $applications = $candidate->applications()
            ->with('job.company')
            ->latest()
            ->get();

        return view('applications.index', compact('applications'));
    }

    public function store(Job $job)
    {
        if (Auth::user()->role !== 'candidate') {
            abort(403);
        }

        $candidate = Auth::user()->candidateProfile;

$existing = Application::where('job_id', $job->id)
    ->where('candidate_profile_id', $candidate->id)
    ->exists();

        if ($existing) {
            return back()->with('error', 'Você já se candidatou a esta vaga.');
        }

        Application::create([
            'job_id' => $job->id,
            'candidate_profile_id' => $candidate->id,
            'status' => 'Enviada',
        ]);

        return redirect()->route('applications.index')
            ->with('success', 'Candidatura enviada com sucesso!');
    }
}
