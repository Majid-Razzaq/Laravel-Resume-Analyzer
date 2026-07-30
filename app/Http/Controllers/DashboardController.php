<?php

namespace App\Http\Controllers;

use App\Models\Resume;

class DashboardController extends Controller
{
    public function index()
    {
        $resumes = Resume::where('user_id', auth()->id())
            ->latest()
            ->get();

        $totalResumes = $resumes->count();

        $highestScore = $resumes->max('ats_score') ?? 0;

        $averageScore = round($resumes->avg('ats_score') ?? 0);

        $remainingUploads = max(0, 3 - $totalResumes);

        return view('user.dashboard', compact(
            'resumes',
            'totalResumes',
            'highestScore',
            'averageScore',
            'remainingUploads'
        ));
    }
}
