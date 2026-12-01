<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.candidates', [
            'candidates' => Candidate::query()
                ->where('is_active', true)
                ->withCount('votes')
                ->orderBy('candidate_number')
                ->get(),
            'voterCount' => User::query()->where('is_admin', false)->whereNotNull('nis')->count(),
            'voteCount' => Vote::query()->count(),
            'election' => ElectionSetting::current(),
            'canVote' => ElectionSetting::current()->isVotingOpen(),
            'alreadyVoted' => $request->user()?->vote()->exists() ?? false,
        ]);
    }
}
