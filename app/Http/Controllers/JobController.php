<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::with('company')->latest()->get();

        $compatibilities = [];

        if (Auth::check() && Auth::user()->role === 'candidate') {
            $candidate = Auth::user()->candidateProfile;

            if ($candidate) {
                $needs = $candidate->accessibilityNeeds
                    ->pluck('need')
                    ->toArray();

                foreach ($jobs as $job) {
                    $skills = array_filter(
                        preg_split('/[,;\n]+/', $candidate->skills ?? '')
                    );

                    $matchedSkills = 0;

                    foreach ($skills as $skill) {
                        if (
                            trim($skill) !== '' &&
                            stripos($job->requirements ?? '', trim($skill)) !== false
                        ) {
                            $matchedSkills++;
                        }
                    }

                    $hasSkills = count($skills) > 0;

                    $skillScore = $hasSkills
                        ? ($matchedSkills / count($skills)) * 70
                        : null;

                    $matchedNeeds = 0;

                    foreach ($needs as $need) {
                        if (
                            trim($need) !== '' &&
                            stripos(
                                $job->accessibility_resources ?? '',
                                trim($need)
                            ) !== false
                        ) {
                            $matchedNeeds++;
                        }
                    }

                    $hasNeeds = count($needs) > 0;

                    $accessibilityScore = $hasNeeds
                        ? ($matchedNeeds / count($needs)) * 30
                        : null;

                    if ($hasSkills && $hasNeeds) {
                        $score = $skillScore + $accessibilityScore;
                    } elseif ($hasSkills) {
                        $score = $skillScore;
                    } elseif ($hasNeeds) {
                        $score = ($matchedNeeds / count($needs)) * 100;
                    } else {
                        $score = null;
                    }

                    $compatibilities[$job->id] = $score === null
                        ? null
                        : round($score);
                }
            }
        }

        return view('jobs.index', compact('jobs', 'compatibilities'));
    }

    public function show(Job $job)
    {
        $job->load('company');

        return view('jobs.show', compact('job'));
    }

    public function create()
    {
        
        if (Auth::user()->role !== 'company') {
            abort(403);
        }

        return view('jobs.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'company') {
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'work_mode' => 'required|string',
            'salary' => 'nullable|numeric|min:0',
            'accessibility_resources' => 'nullable|string',
        ]);

        $company = Auth::user()->company;

        $company->jobs()->create($data);

        return redirect()->route('company.dashboard')
            ->with('success', 'Vaga publicada com sucesso!');
    }
}
