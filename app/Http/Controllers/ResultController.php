<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function index(): View
    {
        return view('pages.results', [
            'candidates' => Candidate::query()
                ->withCount('votes')
                ->orderByDesc('votes_count')
                ->orderBy('candidate_number')
                ->get(),
            'voteCount' => Vote::query()->count(),
            'voterCount' => User::query()->where('is_admin', false)->whereNotNull('nis')->count(),
            'election' => ElectionSetting::current(),
        ]);
    }
}
