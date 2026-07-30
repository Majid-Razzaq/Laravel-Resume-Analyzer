<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Resume;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ResumeController extends Controller
{
    public function upload(Request $request)
    {
        $subscription = Subscription::where(
            'user_id',
            Auth::id()
        )->first();

        if (!$subscription) {
            return back()->with(
                'error',
                'No subscription found.'
            );
        }

        $plan = Plan::find(
            $subscription->plan_id
        );

        if (!$plan) {
            return back()->with(
                'error',
                'Invalid subscription plan.'
            );
        }

        $totalUploads = Resume::where(
            'user_id',
            Auth::id()
        )->count();

        if (
            $plan->resume_limit != -1 &&
            $totalUploads >= $plan->resume_limit
        ) {

            return redirect()
                ->route('plans')
                ->with(
                    'error',
                    'Resume upload limit reached. Upgrade your plan.'
                );
        }
        $request->validate([

            'resume' => 'required|mimes:pdf,doc,docx|max:2048'

        ]);

        $file = $request->file('resume');

        $filename = time() . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs('resumes', $filename, 'public');

        $fullPath = storage_path('app/public/' . $path);

        /*    SEND FILE TO PYTHON API*/

        $response = Http::attach(

            'resume',
            file_get_contents($fullPath),
            $filename

        )->post('http://127.0.0.1:5000/analyze');

        $result = $response->json() ?? [];

        // SAFE EXTRACTION

        $skills = $result['skills'] ?? [];
        $feedback = $result['feedback'] ?? [];
        $atsScore = $result['ats_score'] ?? 0;
        $location = $result['location'] ?? 'Unknown';

        // STORE IN DATABASE

        $resume = Resume::create([
            'user_id' => Auth::id(),
            'resume' => $path,

            // ATS SCORE SAFE
            'ats_score' => $atsScore,

            // SAFE SKILLS
            'skills' => !empty($skills) ? implode(', ', $skills) : '',

            'resume_text' => $result['resume_text'] ?? ''
        ]);

        // SEND TO VIEW

        return back()->with([
            'success' => 'Resume analyzed successfully',
            'ats_score' => $resume->ats_score,
            'skills' => $resume->skills,
            'location' => $location,

            'indeed_jobs' => $result['indeed_jobs'] ?? [],
            'linkedin_jobs' => $result['linkedin_jobs'] ?? [],

            // IMPORTANT: ALWAYS ARRAY
            'feedback' => is_array($feedback) ? $feedback : []
        ]);
    }
}
