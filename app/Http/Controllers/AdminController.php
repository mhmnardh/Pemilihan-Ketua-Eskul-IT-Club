<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('pages.admin', [
            'candidates' => Candidate::query()->withCount('votes')->orderBy('candidate_number')->get(),
            'voters' => User::query()
                ->where('is_admin', false)
                ->whereNotNull('nis')
                ->withExists('vote')
                ->orderBy('name')
                ->limit(50)
                ->get(),
            'voterCount' => User::query()->where('is_admin', false)->whereNotNull('nis')->count(),
            'voteCount' => Vote::query()->count(),
            'election' => ElectionSetting::current(),
        ]);
    }

    public function storeCandidate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'candidate_number' => ['required', 'integer', 'min:1', 'max:999', 'unique:candidates,candidate_number'],
            'name' => ['required', 'string', 'max:255'],
            'class_name' => ['required', 'string', 'max:100'],
            'motto' => ['nullable', 'string', 'max:255'],
            'vision' => ['required', 'string', 'max:2000'],
            'missions' => ['required', 'array', 'min:1'],
            'missions.*' => ['required', 'string', 'max:255'],
            'accent' => ['required', Rule::in(['orange', 'blue'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($validated['photo']);

        Candidate::query()->create([
            ...$validated,
            'photo_path' => $this->storeCandidatePhoto($request),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('status', 'Kandidat berhasil ditambahkan.');
    }

    public function updateCandidate(Request $request, Candidate $candidate): RedirectResponse
    {
        $validated = $request->validate([
            'candidate_number' => ['required', 'integer', 'min:1', 'max:999', Rule::unique('candidates')->ignore($candidate)],
            'name' => ['required', 'string', 'max:255'],
            'class_name' => ['required', 'string', 'max:100'],
            'motto' => ['nullable', 'string', 'max:255'],
            'vision' => ['required', 'string', 'max:2000'],
            'missions' => ['required', 'array', 'min:1'],
            'missions.*' => ['required', 'string', 'max:255'],
            'accent' => ['required', Rule::in(['orange', 'blue'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($validated['photo']);

        $previousPhotoPath = $candidate->photo_path;
        $photoPath = $this->storeCandidatePhoto($request);
        if ($photoPath !== null) {
            $validated['photo_path'] = $photoPath;
        }

        $candidate->update([...$validated, 'is_active' => $request->boolean('is_active')]);

        if (
            $photoPath !== null
            && $previousPhotoPath !== null
            && ! Storage::disk('public')->delete($previousPhotoPath)
        ) {
            Log::warning('Unable to delete replaced candidate photo.', [
                'candidate_id' => $candidate->getKey(),
                'photo_path' => $previousPhotoPath,
            ]);
        }

        return back()->with('status', 'Data kandidat berhasil diperbarui.');
    }

    private function storeCandidatePhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $path = $request->file('photo')->store('candidate-photos', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Foto kandidat gagal disimpan.');
        }

        return $path;
    }

    public function destroyCandidate(Candidate $candidate): RedirectResponse
    {
        if ($candidate->votes()->exists()) {
            return back()->withErrors(['candidate' => 'Kandidat dengan suara masuk tidak dapat dihapus.']);
        }

        $candidate->delete();

        return back()->with('status', 'Kandidat berhasil dihapus.');
    }

    public function storeVoter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'max:50', 'regex:/^[0-9]+$/', 'unique:users,nis'],
            'class_name' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::query()->create([
            ...$validated,
            'email' => $validated['nis'] . '@students.invalid',
            'is_admin' => false,
        ]);

        return back()->with('status', 'Akun pemilih berhasil dibuat. Sampaikan NIS dan password secara langsung kepada siswa.');
    }

    public function updateElection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        ElectionSetting::current()->update([
            ...$validated,
            'is_open' => $request->boolean('is_open'),
        ]);

        return back()->with('status', 'Pengaturan pemilihan berhasil diperbarui.');
    }
}
