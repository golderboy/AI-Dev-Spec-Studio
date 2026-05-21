<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\ReviewSummaryService;

class ReviewSummaryController extends Controller
{
    public function show(Project $project, ReviewSummaryService $summary)
    {
        return view('review_summary.show', [
            'project' => $project,
            'summary' => $summary->generate($project),
        ]);
    }

    public function generate(Project $project, ReviewSummaryService $summary)
    {
        return view('review_summary.show', [
            'project' => $project,
            'summary' => $summary->generate($project),
            'generated' => true,
        ]);
    }
}
