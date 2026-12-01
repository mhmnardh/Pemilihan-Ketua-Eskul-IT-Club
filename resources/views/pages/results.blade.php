@extends('layouts.app')
@section('title', 'Hasil Pemilihan')
@section('content')
    <section class="page-hero result-hero">
        <div class="eyebrow"><span class="live-dot"></span> HASIL PEMILIHAN</div>
        <h1>Suara yang<br><span>telah terkumpul.</span></h1>
        <p>Perolehan suara saat ini untuk {{ $election->title }}.</p>
    </section>
    <section class="section results-section">
        <div class="result-summary">
            <div><span class="eyebrow">TOTAL SUARA MASUK</span><strong>{{ $voteCount }}</strong><small>Diperbarui setiap
                    halaman dimuat</small></div>
            <div><span
                    class="eyebrow">PARTISIPASI</span><strong>{{ $voterCount ? number_format(($voteCount / $voterCount) * 100, 1, ',', '.') : '0' }}%</strong><small>{{ $voterCount }}
                    pemilih terdaftar</small></div>
            <div><span class="eyebrow">STATUS PEMILIHAN</span><strong
                    class="{{ $election->isVotingOpen() ? 'status-open' : '' }}">{{ $election->isVotingOpen() ? 'Berlangsung' : 'Ditutup' }}</strong><small>{{ $election->title }}</small>
            </div>
        </div>
        <div class="result-card">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">PEROLEHAN SUARA</div>
                    <h2>Setiap suara berarti.</h2>
                </div><span class="muted-pill">Data terkini</span>
            </div>
            @forelse($candidates as $candidate)
                @php($percentage = $voteCount ? round(($candidate->votes_count / $voteCount) * 100, 1) : 0)
                <div class="result-row">
                    <div class="result-person"><span
                            class="result-avatar avatar-{{ $candidate->accent }}">
                            @if ($candidate->photo_url)
                                <img class="avatar-photo" src="{{ $candidate->photo_url }}"
                                    alt="Foto {{ $candidate->name }}" loading="lazy">
                            @else
                                {{ strtoupper(substr($candidate->name, 0, 2)) }}
                            @endif
                        </span>
                        <div><strong>{{ $candidate->name }}</strong><small>Kandidat
                                {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}</small></div>
                    </div><strong class="result-percent">{{ number_format($percentage, 1, ',', '.') }}%</strong>
                    <div class="progress {{ $candidate->accent === 'blue' ? 'blue-progress' : '' }}"><span
                            style="width: {{ $percentage }}%"></span></div><small
                        class="vote-count">{{ $candidate->votes_count }} suara</small>
                </div>
            @empty
                <p class="demo-note">Belum ada kandidat untuk ditampilkan.</p>
            @endforelse
        </div>
    </section>
@endsection
