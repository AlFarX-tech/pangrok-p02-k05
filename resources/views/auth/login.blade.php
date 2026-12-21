@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="pk-card">
            <div class="pk-card-header d-flex justify-content-between align-items-center">
                <span>Masuk Sistem</span>
                <span class="pk-stamp pk-stamp-ink">POST /api/login</span>
            </div>

            <div class="p-4">
                <h1 class="pk-display fs-3 mb-1">Akses PANGROK</h1>
                <p class="pk-muted small mb-4">
                    Gunakan akun <strong>Petugas</strong> untuk mencatat harga, atau akun <strong>Pimpinan</strong> untuk memantau data (read-only).
                </p>

                <div id="login-alert" class="pk-alert pk-alert-error d-none mb-3" role="alert"></div>

                <form id="login-form" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label pk-label">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control pk-input"
                            placeholder="petugas@ukri.test"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label pk-label">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control pk-input"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button type="submit" id="btn-submit" class="btn btn-pk btn-pk-primary w-100">
                        Masuk ke PANGROK
                    </button>
                </form>

                <hr class="pk-divider">

                {{-- Pintasan isi cepat akun uji seeder --}}
                <div class="small fw-bold text-uppercase mb-2" style="letter-spacing: 0.05em;">Akun Uji Cepat (Seeder)</div>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-pk btn-pk-light btn-sm text-start d-flex justify-content-between align-items-center" data-fill="petugas@ukri.test">
                        <span class="pk-mono">petugas@ukri.test</span>
                        <span class="pk-stamp pk-stamp-red">petugas</span>
                    </button>
                    <button type="button" class="btn btn-pk btn-pk-light btn-sm text-start d-flex justify-content-between align-items-center" data-fill="pimpinan@ukri.test">
                        <span class="pk-mono">pimpinan@ukri.test</span>
                        <span class="pk-stamp pk-stamp-mustard">pimpinan</span>
                    </button>
                </div>
                <div class="pk-muted small mt-2">Password keduanya: <code class="pk-mono text-dark">password123</code></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('login-form');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const alertBox = document.getElementById('login-alert');
        const btnSubmit = document.getElementById('btn-submit');

        // Jika sudah punya token aktif, langsung tawarkan / arahkan ke ringkasan
        if (window.pangrok.getToken()) {
            showAlert('Kamu sudah login. Mengalihkan ke halaman ringkasan...', false);
            setTimeout(() => {
                window.location.href = '{{ route('dashboard') }}';
            }, 600);
        }

        // Isi cepat form dari tombol akun uji
        document.querySelectorAll('[data-fill]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                emailInput.value = btn.getAttribute('data-fill');
                passwordInput.value = 'password123';
                hideAlert();
            });
        });

        function showAlert(message, isError = true) {
            alertBox.textContent = message;
            alertBox.className = 'pk-alert mb-3 ' + (isError ? 'pk-alert-error' : 'pk-alert-ok');
        }

        function hideAlert() {
            alertBox.classList.add('d-none');
        }

        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            hideAlert();

            const email = emailInput.value.trim();
            const password = passwordInput.value;

            if (!email || !password) {
                showAlert('Email dan password wajib diisi.');
                return;
            }

            btnSubmit.disabled = true;
            btnSubmit.textContent = 'Memeriksa...';

            try {
                const res = await window.pangrok.api.post('/login', { email, password });
                const { token, user } = res.data;

                window.pangrok.saveSession(token, user);
                showAlert('Berhasil masuk sebagai ' + user.name + ' (' + user.role + ').', false);

                setTimeout(() => {
                    window.location.href = '{{ route('dashboard') }}';
                }, 400);
            } catch (err) {
                const msg = err.response?.data?.message || 'Gagal terhubung ke server API.';
                showAlert(msg, true);
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Masuk ke PANGROK';
            }
        });
    });
</script>
@endpush
