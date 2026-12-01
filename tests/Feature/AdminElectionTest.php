<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use Database\Seeders\StudentVoterSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class AdminElectionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_candidate(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.candidates.store'), [
                'candidate_number' => 7,
                'name' => 'Alya Hartono',
                'class_name' => 'XI IPA 1',
                'motto' => 'Belajar dan berkarya.',
                'vision' => 'Membentuk komunitas yang terbuka.',
                'missions' => ['Latihan rutin.', 'Berbagi ilmu.'],
                'accent' => 'orange',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('candidates', [
            'candidate_number' => 7,
            'name' => 'Alya Hartono',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_upload_candidate_photo_and_public_pages_display_it(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.candidates.store'), [
                'candidate_number' => 7,
                'name' => 'Alya Hartono',
                'class_name' => 'XI IPA 1',
                'vision' => 'Membentuk komunitas yang terbuka.',
                'missions' => ['Latihan rutin.'],
                'accent' => 'orange',
                'photo' => $this->fakePng('alya.png'),
            ])
            ->assertRedirect();

        $candidate = Candidate::query()->where('candidate_number', 7)->firstOrFail();
        Storage::disk('public')->assertExists($candidate->photo_path);

        foreach (['home', 'candidates.index', 'results.index'] as $route) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee($candidate->photo_url, false);
        }
    }

    public function test_admin_cannot_upload_a_non_image_as_candidate_photo(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->from(route('admin.index'))
            ->post(route('admin.candidates.store'), [
                'candidate_number' => 7,
                'name' => 'Alya Hartono',
                'class_name' => 'XI IPA 1',
                'vision' => 'Membentuk komunitas yang terbuka.',
                'missions' => ['Latihan rutin.'],
                'accent' => 'orange',
                'photo' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('admin.index'))
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseMissing('candidates', ['candidate_number' => 7]);
    }

    public function test_admin_can_replace_a_candidates_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $previousPhotoPath = $this->fakePng('previous.png')->store('candidate-photos', 'public');
        $candidate = Candidate::factory()->create(['photo_path' => $previousPhotoPath]);

        $this->actingAs($admin)
            ->put(route('admin.candidates.update', $candidate), [
                'candidate_number' => $candidate->candidate_number,
                'name' => $candidate->name,
                'class_name' => $candidate->class_name,
                'motto' => $candidate->motto,
                'vision' => $candidate->vision,
                'missions' => $candidate->missions,
                'accent' => $candidate->accent,
                'is_active' => 1,
                'photo' => $this->fakePng('replacement.png'),
            ])
            ->assertRedirect();

        $replacementPhotoPath = $candidate->refresh()->photo_path;

        $this->assertNotSame($previousPhotoPath, $replacementPhotoPath);
        Storage::disk('public')->assertMissing($previousPhotoPath);
        Storage::disk('public')->assertExists($replacementPhotoPath);
    }

    private function fakePng(string $filename): UploadedFile
    {
        $content = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/Y5sAAAAASUVORK5CYII=',
            true,
        );

        if ($content === false) {
            throw new RuntimeException('Unable to decode the test image.');
        }

        return UploadedFile::fake()->createWithContent($filename, $content);
    }

    public function test_admin_can_create_voter_account_with_hashed_password(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.voters.store'), [
                'name' => 'Bima Pratama',
                'nis' => '20261234',
                'class_name' => 'XI IPA 2',
                'password' => 'student-password',
            ])
            ->assertRedirect();

        $voter = User::query()->where('nis', '20261234')->firstOrFail();

        $this->assertFalse($voter->is_admin);
        $this->assertTrue(Hash::check('student-password', $voter->password));
    }

    public function test_admin_can_update_election_status_and_dates(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        ElectionSetting::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.election.update'), [
                'title' => 'Pemilihan Pengurus 2026',
                'starts_at' => '2026-12-10 08:00:00',
                'ends_at' => '2026-12-15 17:00:00',
                'is_open' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('election_settings', [
            'id' => 1,
            'title' => 'Pemilihan Pengurus 2026',
            'is_open' => true,
        ]);
    }

    public function test_admin_cannot_delete_candidate_with_recorded_votes(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $candidate = Candidate::factory()->create();
        Vote::factory()->create(['candidate_id' => $candidate->id]);

        $this->actingAs($admin)
            ->delete(route('admin.candidates.destroy', $candidate))
            ->assertSessionHasErrors('candidate');

        $this->assertModelExists($candidate);
    }

    public function test_public_pages_render_current_candidate_and_vote_data(): void
    {
        $candidate = Candidate::factory()->create(['name' => 'Alya Hartono']);
        Vote::factory()->create(['candidate_id' => $candidate->id]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Alya Hartono');

        $this->get(route('candidates.index'))
            ->assertOk()
            ->assertSee('Alya Hartono');

        $this->get(route('results.index'))
            ->assertOk()
            ->assertSee('Alya Hartono')
            ->assertSee('1 suara');
    }

    public function test_student_voter_seeder_creates_named_password_accounts(): void
    {
        $this->seed(StudentVoterSeeder::class);

        $student = User::query()->where('nis', '0092949440')->firstOrFail();

        $this->assertSame('Arya Pamukhur Prabawa', $student->name);
        $this->assertFalse($student->is_admin);
        $this->assertTrue(Hash::check('Arya Pamukhur Prabawa', $student->password));
        $this->assertSame(42, User::query()->where('is_admin', false)->count());
    }

    public function test_admin_dashboard_renders_account_and_candidate_data(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        User::factory()->create(['name' => 'Siswa Uji', 'nis' => '20260005']);
        Candidate::factory()->create(['name' => 'Alya Hartono']);

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Siswa Uji')
            ->assertSee('Alya Hartono');
    }
}
