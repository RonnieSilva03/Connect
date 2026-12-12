<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidateController extends Controller
{
    public function profile()
    {
        if (Auth::user()->role !== 'candidate') {
            abort(403);
        }

        $candidate = Auth::user()->candidateProfile;
        $needs = $candidate->accessibilityNeeds->pluck('need')->toArray();

        return view('candidate.profile', compact('candidate', 'needs'));
    }

    public function update(Request $request)
    {
        if (Auth::user()->role !== 'candidate') {
            abort(403);
        }

        $data = $request->validate([
            'phone' => 'nullable|string|max:30',
            'education' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'skills' => 'nullable|string',
            'accessibility_needs' => 'nullable|array',
            'accessibility_needs.*' => 'string|max:255',
        ]);

        $candidate = Auth::user()->candidateProfile;

        $candidate->update([
            'phone' => $data['phone'] ?? null,
            'education' => $data['education'] ?? null,
            'area' => $data['area'] ?? null,
            'skills' => $data['skills'] ?? null,
        ]);
        $accessibilityNeeds = $data['accessibility_needs'] ?? [];

        if ($request->filled('custom_need')) {
            $accessibilityNeeds[] = $request->input('custom_need');
        }

        $candidate->accessibilityNeeds()->delete();

        foreach ($accessibilityNeeds as $need) {
            if (trim($need) !== '') {
                $candidate->accessibilityNeeds()->create([
                    'need' => $need,
                ]);
            }
        }

        return redirect()->route('candidate.profile')
            ->with('success', 'Perfil atualizado com sucesso!');
    }
}
