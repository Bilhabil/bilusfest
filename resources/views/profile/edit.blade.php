@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="mb-4" style="font-weight: 800; letter-spacing: -0.05em; color: #0F172A;">Pengaturan Profil</h1>
            <p class="text-muted mb-5">Ubah nama panggilan atau kata sandi akun Anda secara berkala untuk meningkatkan keamanan.</p>

            <!-- Card 1: Informasi Profil -->
            <div class="card shadow-sm border-0 mb-4 p-4" style="border-radius: 24px; background: #fff; border: 1px solid rgba(148, 163, 184, 0.16);">
                <div class="card-body">
                    <h3 class="mb-3" style="font-weight: 800; font-size: 1.3rem; color: #0F172A;">Informasi Profil</h3>
                    <p class="text-muted mb-4" style="font-size: 0.92rem;">Perbarui informasi nama akun Anda.</p>

                    @if(session('status') === 'profile-updated')
                        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
                            Profil berhasil diperbarui.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="mb-3">
                            <label for="name" class="form-label" style="font-weight: 700; color: #475569;">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required style="border-radius: 12px; min-height: 48px; border-color: rgba(148, 163, 184, 0.22);">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label" style="font-weight: 700; color: #475569;">Email</label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" readonly style="border-radius: 12px; min-height: 48px; border-color: rgba(148, 163, 184, 0.22); background-color: #f1f5f9; color: #64748b; cursor: not-allowed;">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary-custom" style="padding: 0.7rem 1.8rem;">Simpan Profil</button>
                    </form>
                </div>
            </div>

            <!-- Card 2: Perbarui Password -->
            <div class="card shadow-sm border-0 mb-4 p-4" style="border-radius: 24px; background: #fff; border: 1px solid rgba(148, 163, 184, 0.16);">
                <div class="card-body">
                    <h3 class="mb-3" style="font-weight: 800; font-size: 1.3rem; color: #0F172A;">Perbarui Kata Sandi</h3>
                    <p class="text-muted mb-4" style="font-size: 0.92rem;">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>

                    @if(session('status') === 'password-updated')
                        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
                            Kata sandi berhasil diperbarui.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="current_password" class="form-label" style="font-weight: 700; color: #475569;">Kata Sandi Saat Ini</label>
                            <input type="password" id="current_password" name="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required style="border-radius: 12px; min-height: 48px; border-color: rgba(148, 163, 184, 0.22);">
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label" style="font-weight: 700; color: #475569;">Kata Sandi Baru</label>
                            <input type="password" id="password" name="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" required style="border-radius: 12px; min-height: 48px; border-color: rgba(148, 163, 184, 0.22);">
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label" style="font-weight: 700; color: #475569;">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" required style="border-radius: 12px; min-height: 48px; border-color: rgba(148, 163, 184, 0.22);">
                            @error('password_confirmation', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary-custom" style="padding: 0.7rem 1.8rem;">Ubah Kata Sandi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
