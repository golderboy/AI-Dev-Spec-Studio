<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ReviewNote;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ReviewNoteService
{
    public function create(Project $project, array $data, ?Model $reviewable = null): ReviewNote
    {
        if ($reviewable) {
            $data['reviewable_type'] = $reviewable::class;
            $data['reviewable_id'] = $reviewable->getKey();
        }

        return $project->reviewNotes()->create($data);
    }

    public function openCriticalOrHigh(Project $project): Collection
    {
        return $project->reviewNotes()
            ->whereIn('severity', ['critical', 'high'])
            ->whereIn('status', ['open', 'in_progress'])
            ->latest()
            ->get();
    }

    public function forReviewable(Project $project, Model $reviewable): Collection
    {
        return $project->reviewNotes()
            ->where('reviewable_type', $reviewable::class)
            ->where('reviewable_id', $reviewable->getKey())
            ->latest()
            ->get();
    }
}
