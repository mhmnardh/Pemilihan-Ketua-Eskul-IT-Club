<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ElectionVotingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_when_submitting_a_vote(): void
    {
        $candidate = Candidate::factory()->create();

        $this->post(route('votes.store', $candidate))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('votes', 0);
    }

    public function test_voter_can_vote_once_and_a_second_vote_is_rejected(): void
    {
        ElectionSetting::factory()->create();
        $voter = User::factory()->create(['nis' => '20260001']);
        $firstCandidate = Candidate::factory()->create();
        $secondCandidate = Candidate::factory()->create();

        $this->actingAs($voter)
            ->post(route('votes.store', $firstCandidate))
            ->assertRedirect(route('results.index'));

        $this->post(route('votes.store', $secondCandidate))
            ->assertSessionHasErrors('vote');

        $this->assertDatabaseHas('votes', [
            'user_id' => $voter->id,
            'candidate_id' => $firstCandidate->id,
        ]);
        $this->assertDatabaseCount('votes', 1);
    }

    public function test_closed_election_does_not_store_a_vote(): void
    {
        ElectionSetting::factory()->create(['is_open' => false]);
        $voter = User::factory()->create(['nis' => '20260002']);
        $candidate = Candidate::factory()->create();

        $this->actingAs($voter)
            ->post(route('votes.store', $candidate))
            ->assertSessionHasErrors('vote');

        $this->assertDatabaseCount('votes', 0);
    }

    public function test_admin_cannot_cast_a_voter_ballot(): void
    {
        ElectionSetting::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $candidate = Candidate::factory()->create();

        $this->actingAs($admin)
            ->post(route('votes.store', $candidate))
            ->assertForbidden();

        $this->assertDatabaseCount('votes', 0);
    }

    public function test_authenticated_voter_receives_csrf_protected_vote_form(): void
    {
        $voter = User::factory()->create(['nis' => '20260006']);
        $candidate = Candidate::factory()->create();

        $this->actingAs($voter)
            ->get(route('candidates.index'))
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee(route('votes.store', $candidate), false);
    }

    public function test_voter_can_sign_in_with_nis_and_password(): void
    {
        $voter = User::factory()->create([
            'nis' => '20260003',
            'password' => 'student-password',
        ]);

        $this->post(route('login.store'), [
            'nis' => '20260003',
            'password' => 'student-password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($voter);
    }

    public function test_regular_voter_cannot_open_admin_dashboard(): void
    {
        $voter = User::factory()->create(['nis' => '20260004']);

        $this->actingAs($voter)
            ->get(route('admin.index'))
            ->assertForbidden();
    }
}
