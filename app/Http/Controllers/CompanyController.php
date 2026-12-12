<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function dashboard()
    {
        if (Auth::user()->role !== 'company') {
            abort(403);
        }

        $company = Auth::user()->company;
        $jobs = $company->jobs()->latest()->get();

        return view('company.dashboard', compact('company', 'jobs'));
    }

    public function applicants(Job $job)
    {
        $company = Auth::user()->company;

        if (!$company || $job->company_id !== $company->id) {
            abort(403);
        }

        $applications = $job->applications()
            ->with('candidate.user')
            ->latest()
            ->get();

        return view('company.applicants', compact('job', 'applications'));
    }

    public function updateApplication(Request $request, Application $application)
    {
        $company = Auth::user()->company;

        $application->load('job');

        if (!$company || $application->job->company_id !== $company->id) {
            abort(403);
        }

        $data = $request->validate([
            'status' => 'required|in:Enviada,Em análise,Aprovada,Recusada',
        ]);

        $application->update($data);

        return back()->with('success', 'Status da candidatura atualizado!');
    }
}
