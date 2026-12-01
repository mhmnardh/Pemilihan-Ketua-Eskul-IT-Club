@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
    <section class="admin-heading">
        <div>
            <div class="eyebrow">AREA ADMINISTRATOR</div>
            <h1>Ringkasan <span>pemilihan.</span></h1>
            <p>{{ $election->title }}</p>
        </div><span
            class="admin-chip">{{ $election->isVotingOpen() ? '● Pemungutan dibuka' : '● Pemungutan ditutup' }}</span>
    </section>
    <section class="admin-stats">
        <div class="admin-stat"><span>Total pemilih</span><strong>{{ $voterCount }}</strong><small>Akun siswa
                terdaftar</small></div>
        <div class="admin-stat"><span>Suara
                masuk</span><strong>{{ $voteCount }}</strong><small>{{ $voterCount ? number_format(($voteCount / $voterCount) * 100, 1, ',', '.') : '0' }}%
                partisipasi</small></div>
        <div class="admin-stat"><span>Jumlah
                kandidat</span><strong>{{ $candidates->count() }}</strong><small>{{ $candidates->where('is_active', true)->count() }}
                kandidat aktif</small></div>
        <div class="admin-stat"><span>Status</span><strong
                class="{{ $election->isVotingOpen() ? 'status-open' : '' }}">{{ $election->isVotingOpen() ? 'Aktif' : 'Ditutup' }}</strong><small>{{ $election->starts_at?->format('d M Y H:i') ?? 'Tanpa jadwal mulai' }}</small>
        </div>
    </section>

    <section class="admin-content" id="pengaturan">
        <div class="admin-panel">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">JADWAL & STATUS</div>
                    <h2>Pengaturan pemilihan</h2>
                </div>
            </div>
            <form class="demo-form" action="{{ route('admin.election.update') }}" method="POST">
                @csrf
                @method('PUT')
                <label for="title">Nama pemilihan</label><input id="title" name="title"
                    value="{{ old('title', $election->title) }}" required>
                <label for="starts_at">Mulai</label><input id="starts_at" type="datetime-local" name="starts_at"
                    value="{{ old('starts_at', $election->starts_at?->format('Y-m-d\TH:i')) }}">
                <label for="ends_at">Selesai</label><input id="ends_at" type="datetime-local" name="ends_at"
                    value="{{ old('ends_at', $election->ends_at?->format('Y-m-d\TH:i')) }}">
                <label><input type="checkbox" name="is_open" value="1" @checked(old('is_open', $election->is_open))> Izinkan pemungutan
                    suara</label>
                <button class="btn btn-primary" type="submit">Simpan pengaturan</button>
            </form>
        </div>
        <div class="admin-panel admin-side">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">AKUN PEMILIH</div>
                    <h2>Tambah siswa</h2>
                </div>
            </div>
            <form class="demo-form" action="{{ route('admin.voters.store') }}" method="POST">
                @csrf
                <label for="voter-name">Nama lengkap</label><input id="voter-name" name="name"
                    value="{{ old('name') }}" required>
                <label for="voter-nis">NIS</label><input id="voter-nis" name="nis" inputmode="numeric"
                    value="{{ old('nis') }}" required>
                <label for="voter-class">Kelas</label><input id="voter-class" name="class_name"
                    value="{{ old('class_name') }}" required>
                <label for="voter-password">Password awal</label><input id="voter-password" type="password" name="password"
                    minlength="8" required>
                <button class="btn btn-primary" type="submit">Buat akun</button>
            </form>
        </div>
    </section>

    <section class="section" id="kandidat">
        <div class="section-heading">
            <div>
                <div class="eyebrow">DATA PEMILIHAN</div>
                <h2>Kelola kandidat</h2>
            </div>
        </div>
        <div class="admin-panel">
            <form class="demo-form" action="{{ route('admin.candidates.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <label for="candidate-number">Nomor kandidat</label><input id="candidate-number" type="number"
                    min="1" max="999" name="candidate_number"
                    value="{{ old('candidate_number', $candidates->max('candidate_number') + 1) }}" required>
                <label for="candidate-name">Nama lengkap</label><input id="candidate-name" name="name" required>
                <label for="candidate-class">Kelas</label><input id="candidate-class" name="class_name" required>
                <label for="candidate-photo">Foto kandidat</label>
                <input id="candidate-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                <small class="form-hint">JPG, PNG, atau WebP, maksimal 2 MB.</small>
                <label for="candidate-motto">Motto</label><input id="candidate-motto" name="motto">
                <label for="candidate-vision">Visi</label>
                <textarea id="candidate-vision" name="vision" required></textarea>
                <label>Misi</label><input name="missions[]" aria-label="Misi pertama" required><input name="missions[]"
                    aria-label="Misi kedua" required><input name="missions[]" aria-label="Misi ketiga" required>
                <label for="candidate-accent">Warna aksen</label><select id="candidate-accent" name="accent">
                    <option value="orange">Oranye</option>
                    <option value="blue">Biru</option>
                </select>
                <label><input type="checkbox" name="is_active" value="1" checked> Kandidat aktif</label>
                <button class="btn btn-primary" type="submit">Tambah kandidat</button>
            </form>
        </div>

        <div class="candidate-detail-grid">
            @foreach ($candidates as $candidate)
                <article class="admin-panel">
                    <h3>Kandidat {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }} ·
                        {{ $candidate->votes_count }} suara</h3>
                    @if ($candidate->photo_url)
                        <img class="admin-candidate-photo" src="{{ $candidate->photo_url }}"
                            alt="Foto {{ $candidate->name }}" loading="lazy">
                    @endif
                    <form class="demo-form" action="{{ route('admin.candidates.update', $candidate) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <label>Nomor kandidat</label><input type="number" min="1" max="999"
                            name="candidate_number" value="{{ $candidate->candidate_number }}" required>
                        <label>Nama</label><input name="name" value="{{ $candidate->name }}" required>
                        <label>Kelas</label><input name="class_name" value="{{ $candidate->class_name }}" required>
                        <label for="candidate-photo-{{ $candidate->id }}">Ganti foto kandidat</label>
                        <input id="candidate-photo-{{ $candidate->id }}" type="file" name="photo"
                            accept="image/jpeg,image/png,image/webp">
                        <small class="form-hint">Kosongkan untuk mempertahankan foto saat ini.</small>
                        <label>Motto</label><input name="motto" value="{{ $candidate->motto }}">
                        <label>Visi</label>
                        <textarea name="vision" required>{{ $candidate->vision }}</textarea>
                        <label>Misi</label>
                        @foreach ($candidate->missions as $mission)
                            <input name="missions[]" value="{{ $mission }}" required>
                        @endforeach
                        <label>Warna aksen</label><select name="accent">
                            <option value="orange" @selected($candidate->accent === 'orange')>Oranye</option>
                            <option value="blue" @selected($candidate->accent === 'blue')>Biru</option>
                        </select>
                        <label><input type="checkbox" name="is_active" value="1" @checked($candidate->is_active)>
                            Kandidat aktif</label>
                        <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                    </form>
                    @if ($candidate->votes_count === 0)
                        <form action="{{ route('admin.candidates.destroy', $candidate) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline" type="submit">Hapus kandidat</button>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    <section class="section" id="pemilih">
        <div class="section-heading">
            <div>
                <div class="eyebrow">AKUN SISWA</div>
                <h2>Daftar pemilih</h2>
            </div><span class="muted-pill">{{ $voterCount }} terdaftar · menampilkan maksimal 50</span>
        </div>
        <div class="admin-menu">
            @forelse($voters as $voter)
                <div><span>♙</span>
                    <div><strong>{{ $voter->name }}</strong><small>{{ $voter->nis }} ·
                            {{ $voter->class_name }}</small></div>
                    <b>{{ $voter->vote_exists ? 'Sudah memilih' : 'Belum memilih' }}</b>
                </div>
            @empty
                <p class="demo-note">Belum ada akun pemilih. Tambahkan siswa melalui formulir di atas.</p>
            @endforelse
        </div>
    </section>
@endsection
