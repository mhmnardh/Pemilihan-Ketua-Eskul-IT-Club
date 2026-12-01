@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
    <section class="hero">
        <div class="hero-copy">
            <div class="eyebrow"><span class="live-dot"></span> {{ strtoupper($election->title) }}</div>
            <h1>Satu suara,<br><span>banyak perubahan.</span></h1>
            <p>Kenali calon pemimpin IT Clubmu, pahami visi-misinya, lalu tentukan pilihan terbaik. Masa depan komunitas IT
                Club ada di tanganmu.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('candidates.index') }}">Lihat kandidat <span>→</span></a>
                <a class="text-link" href="#cara-memilih">Bagaimana cara memilih? <span>↘</span></a>
            </div>
            <div class="hero-proof">
                <div class="avatar-stack"><i>A</i><i>B</i><i>C</i><i>+</i></div><span><strong>Suara kamu
                        berarti.</strong><br>Gunakan hak pilihmu dengan bertanggung jawab.</span>
            </div>
        </div>
        <div class="hero-art">
            <div class="art-orbit orbit-one"></div>
            <div class="art-orbit orbit-two"></div>
            <div class="vote-card">
                <div class="vote-card-top"><span class="mini-label">YOUR VOICE MATTERS</span><span class="sparkle">✳</span>
                </div>
                <div class="ballot-box">
                    <div class="ballot-paper"><span class="paper-check">✓</span><i></i><i></i><i></i></div>
                    <div class="box-slot"></div>
                </div>
                <div class="vote-card-bottom"><strong>Make it count.</strong><span>Be part of the change.</span></div>
            </div>
            <div class="floating-note note-top"><span>✦</span> Pilih pemimpinmu</div>
            <div class="floating-note note-bottom"><span class="note-check">✓</span> Satu akun, satu suara</div>
            <div class="art-sticker">2026<br><small>VOTE!</small></div>
        </div>
    </section>

    <section class="stats-strip">
        <div><strong>{{ $candidateCount }}</strong><span>Kandidat<br>terdaftar</span></div>
        <div><strong>{{ $voterCount }}</strong><span>Pemilih<br>terdaftar</span></div>
        <div><strong>{{ $voteCount }}</strong><span>Suara<br>terkumpul</span></div>
        <div class="stats-note">PEMILIHAN YANG JUJUR DIMULAI DARI PILIHANMU.</div>
    </section>

    <section class="section candidates-preview">
        <div class="section-heading">
            <div>
                <div class="eyebrow">KENALI CALON PEMIMPIN</div>
                <h2>Siapa yang akan<br>membawa perubahan?</h2>
            </div>
            <a class="text-link" href="{{ route('candidates.index') }}">Lihat semua kandidat <span>→</span></a>
        </div>
        <div class="candidate-grid">
            @forelse($candidates as $candidate)
                <article class="candidate-card candidate-{{ $candidate->accent }}">
                    <div class="candidate-number">KANDIDAT
                        {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="candidate-avatar avatar-{{ $candidate->accent }}">
                        @if ($candidate->photo_url)
                            <img class="avatar-photo" src="{{ $candidate->photo_url }}" alt="Foto {{ $candidate->name }}"
                                loading="lazy">
                        @else
                            {{ strtoupper(substr($candidate->name, 0, 2)) }}
                        @endif
                    </div>
                    <h3>{{ $candidate->name }}</h3>
                    <p class="candidate-role">{{ $candidate->class_name }} · Calon Ketua IT Club</p>
                    <div class="candidate-quote">“{{ $candidate->motto }}”</div>
                    <a href="{{ route('candidates.index') }}" class="card-link">Kenali lebih dekat <span>↗</span></a>
                </article>
            @empty
                <p class="demo-note">Belum ada kandidat yang terdaftar.</p>
            @endforelse
        </div>
    </section>

    <section class="how-section" id="cara-memilih">
        <div class="how-intro">
            <div class="eyebrow">MUDAH & PRAKTIS</div>
            <h2>Tiga langkah<br>untuk ikut menentukan.</h2>
            <p>Proses pemilihan dirancang sederhana agar semua siswa dapat berpartisipasi.</p>
        </div>
        <div class="steps">
            <div class="step"><span>01</span>
                <div>
                    <h3>Masuk ke akunmu</h3>
                    <p>Gunakan NIS dan password yang diberikan oleh sekolah.</p>
                </div><b>↗</b>
            </div>
            <div class="step"><span>02</span>
                <div>
                    <h3>Kenali para kandidat</h3>
                    <p>Baca visi, misi, dan program kerja setiap calon.</p>
                </div><b>↗</b>
            </div>
        </div>
    </section>
    <section class="closing-cta">
        <div><span class="eyebrow">SUARAMU ADALAH MASA DEPAN</span>
            <h2>Jangan cuma jadi penonton.<br><em>Jadilah bagian dari perubahan.</em></h2>
        </div><a class="btn btn-light"
            href="{{ $canVote ? route('login') : route('results.index') }}">{{ $canVote ? 'Mulai memilih' : 'Lihat hasil' }}
            <span>→</span></a>
    </section>
@endsection
