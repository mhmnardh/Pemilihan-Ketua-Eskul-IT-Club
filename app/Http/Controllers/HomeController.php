<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'candidates' => Candidate::query()
                ->where('is_active', true)
                ->withCount('votes')
                ->orderBy('candidate_number')
                ->limit(2)
                ->get(),
            'candidateCount' => Candidate::query()->where('is_active', true)->count(),
            'voterCount' => User::query()->where('is_admin', false)->whereNotNull('nis')->count(),
            'voteCount' => Vote::query()->count(),
            'election' => ElectionSetting::current(),
            'canVote' => ElectionSetting::current()->isVotingOpen(),
        ]);
    }
}
