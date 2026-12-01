<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\Vote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    public function store(Request $request, Candidate $candidate): RedirectResponse
    {
        $election = ElectionSetting::current();

        if (! $election->isVotingOpen()) {
            return back()->withErrors(['vote' => 'Pemungutan suara sedang ditutup.']);
        }

        if (! $candidate->is_active) {
            return back()->withErrors(['vote' => 'Kandidat ini tidak tersedia untuk dipilih.']);
        }

        $vote = DB::transaction(fn(): Vote => Vote::query()->firstOrCreate(
            ['user_id' => $request->user()->getKey()],
            ['candidate_id' => $candidate->getKey()],
        ));

        if (! $vote->wasRecentlyCreated) {
            return back()->withErrors(['vote' => 'Akun ini sudah menggunakan hak pilihnya.']);
        }

        return redirect()->route('results.index')->with('status', 'Suara berhasil dicatat. Terima kasih sudah berpartisipasi.');
    }
}
