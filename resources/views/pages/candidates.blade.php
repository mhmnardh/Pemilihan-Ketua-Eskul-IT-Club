@extends('layouts.app')
@section('title', 'Kandidat')
@section('content')
    <section class="page-hero">
        <div class="eyebrow">{{ strtoupper($election->title) }}</div>
        <h1>Kenali calon<br><span>pemimpinmu.</span></h1>
        <p>Setiap kandidat punya cerita, gagasan, dan rencana. Luangkan waktu untuk mengenal mereka sebelum menentukan
            pilihan.</p>
    </section>
    <section class="section candidate-list">
        <div class="section-heading">
            <div>
                <div class="eyebrow">DAFTAR KANDIDAT</div>
                <h2>{{ $candidates->count() }} kandidat, satu pilihan.</h2>
            </div><span class="muted-pill">{{ $canVote ? 'Pemungutan suara dibuka' : 'Pemungutan suara ditutup' }}</span>
        </div>
        <div class="candidate-detail-grid">
            @forelse($candidates as $candidate)
                <article class="detail-card">
                    <div class="detail-top {{ $candidate->accent }}-bg"><span>KANDIDAT
                            {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="detail-avatar">
                            @if ($candidate->photo_url)
                                <img class="avatar-photo" src="{{ $candidate->photo_url }}" alt="Foto {{ $candidate->name }}"
                                    loading="lazy">
                            @else
                                {{ strtoupper(substr($candidate->name, 0, 2)) }}
                            @endif
                        </div>
                    </div>
                    <div class="detail-body">
                        <h3>{{ $candidate->name }}</h3>
                        <p class="detail-class">{{ $candidate->class_name }} · Calon Ketua</p>
                        <p class="detail-motto">“{{ $candidate->motto }}”</p>
                        <h4>Visi</h4>
                        <p>{{ $candidate->vision }}</p>
                        <h4>Misi</h4>
                        <ul>
                            @foreach ($candidate->missions as $mission)
                                <li>{{ $mission }}</li>
                            @endforeach
                        </ul>
                        @if (!auth()->check())
                            <a class="btn btn-primary" href="{{ route('login') }}">Masuk untuk memilih <span>→</span></a>
                        @elseif(auth()->user()->is_admin)
                            <p class="demo-note">Akun administrator tidak memiliki hak pilih.</p>
                        @elseif($alreadyVoted)
                            <p class="demo-note">Suara dari akunmu sudah tercatat.</p>
                        @elseif($canVote)
                            <button class="btn btn-primary choose-btn" type="button" data-name="{{ $candidate->name }}"
                                data-vote-url="{{ route('votes.store', $candidate) }}">Pilih kandidat
                                <span>→</span></button>
                        @else
                            <p class="demo-note">Pemungutan suara sedang ditutup.</p>
                        @endif
                    </div>
                </article>
            @empty
                <p class="demo-note">Belum ada kandidat aktif. Hubungi panitia pemilihan.</p>
            @endforelse
        </div>
    </section>
    @if (auth()->check() && !auth()->user()->is_admin && !$alreadyVoted && $canVote)
        <div class="modal-backdrop" id="voteModal" aria-hidden="true">
            <div class="modal"><button class="modal-close" type="button" data-close aria-label="Tutup">×</button><span
                    class="modal-icon">✓</span>
                <div class="eyebrow">KONFIRMASI PILIHAN</div>
                <h2>Yakin memilih<br><span id="selectedCandidate">kandidat ini</span>?</h2>
                <p>Pastikan pilihanmu sudah tepat. Suara yang telah dikirim tidak dapat diubah.</p>
                <form id="voteForm" method="POST">@csrf<div class="modal-actions"><button class="btn btn-outline"
                            type="button" data-close>Batal</button><button class="btn btn-primary"
                            type="submit">Konfirmasi pilihan</button></div>
                </form>
            </div>
        </div>
    @endif
@endsection
