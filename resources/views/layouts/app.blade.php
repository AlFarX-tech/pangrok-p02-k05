<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PANGROK') — Pangan Rakyat OK</title>

    {{-- Google Fonts (fallback otomatis ke font sistem jika offline) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=IBM+Plex+Mono:wght@400;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 CDN (tanpa Node.js/npm) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Gaya kustom PANGROK (subtle zine / punk-rock) --}}
    <link href="{{ asset('css/pangrok.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="d-flex flex-column">
    {{-- Strip atas ala buletin cetak --}}
    <div class="pk-strip">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-1">
            <span>P02 &bull; Pemantauan Harga Pangan Pasar Tradisional</span>
            <span class="pk-mono">Kelompok 5 &bull; Kelas A1</span>
        </div>
    </div>

    {{-- Navbar utama --}}
    <header class="pk-topbar">
        <div class="container py-2">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <a href="{{ route('dashboard') }}" class="pk-brand-mark">
                    <span class="pk-brand fs-4 lh-1">PANGROK</span>
                    <span class="pk-brand-tag">PANGAN RAKYAT OK</span>
                </a>

                <nav class="d-flex flex-wrap align-items-center gap-1" aria-label="Menu Utama">
                    <a href="{{ route('dashboard') }}" class="pk-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Ringkasan</a>
                    <a href="{{ route('komoditas.index') }}" class="pk-nav-link {{ request()->routeIs('komoditas.*') ? 'active' : '' }}">Komoditas</a>
                    <a href="{{ route('pasar.index') }}" class="pk-nav-link {{ request()->routeIs('pasar.*') ? 'active' : '' }}">Pasar</a>
                    <a href="{{ route('pencatatan-harga.index') }}" class="pk-nav-link {{ request()->routeIs('pencatatan-harga.*') ? 'active' : '' }}">Catat Harga</a>
                    <a href="{{ route('rekap.index') }}" class="pk-nav-link {{ request()->routeIs('rekap.*') ? 'active' : '' }}">Rekap</a>
                </nav>

                {{-- Area status login dikelola otomatis lewat JS + localStorage --}}
                <div id="pk-auth-area" class="d-flex align-items-center gap-2">
                    <a href="{{ route('login') }}" class="btn btn-pk btn-pk-primary btn-sm">Masuk</a>
                </div>
            </div>
        </div>
    </header>

    {{-- Konten halaman --}}
    <main class="container py-4 flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="pk-footer py-3 mt-auto">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <strong class="text-dark">PANGROK</strong> &mdash; Pangan Rakyat OK &bull; UAS PBW Tema P02
            </div>
            <div class="pk-mono">
                Inisiator: Muhammad Al Faruq &bull; Laravel + Axios CDN
            </div>
        </div>
    </footer>

    {{-- Bootstrap 5 Bundle & Axios CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.7.9/dist/axios.min.js"></script>

    {{-- Konfigurasi global Axios & helper sesi sederhana --}}
    <script>
        (function () {
            const TOKEN_KEY = 'pangrok_token';
            const USER_KEY = 'pangrok_user';

            // Instance Axios utama untuk seluruh REST API /api/*
            const api = axios.create({
                baseURL: '/api',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
            });

            // Sisipkan token Bearer otomatis jika sudah login
            api.interceptors.request.use(function (config) {
                const token = localStorage.getItem(TOKEN_KEY);
                if (token) {
                    config.headers.Authorization = 'Bearer ' + token;
                }
                return config;
            });

            function getSavedUser() {
                try {
                    const raw = localStorage.getItem(USER_KEY);
                    return raw ? JSON.parse(raw) : null;
                } catch (e) {
                    return null;
                }
            }

            function saveSession(token, user) {
                localStorage.setItem(TOKEN_KEY, token);
                localStorage.setItem(USER_KEY, JSON.stringify(user));
                renderAuthArea();
            }

            function clearSession() {
                localStorage.removeItem(TOKEN_KEY);
                localStorage.removeItem(USER_KEY);
                renderAuthArea();
            }

            function formatRupiah(angka) {
                const nilai = Number(angka) || 0;
                return 'Rp' + nilai.toLocaleString('id-ID');
            }

            function escapeHtml(teks) {
                return String(teks ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            async function logout() {
                try {
                    if (localStorage.getItem(TOKEN_KEY)) {
                        await api.post('/logout');
                    }
                } catch (e) {
                    // Tetap hapus sesi lokal meskipun token sudah kedaluwarsa
                } finally {
                    clearSession();
                    window.location.href = '{{ route('login') }}';
                }
            }

            function renderAuthArea() {
                const area = document.getElementById('pk-auth-area');
                if (!area) return;

                const token = localStorage.getItem(TOKEN_KEY);
                const user = getSavedUser();

                if (token && user) {
                    const roleClass = user.role === 'petugas' ? 'pk-stamp-red' : 'pk-stamp-mustard';
                    area.innerHTML = '';

                    const info = document.createElement('div');
                    info.className = 'd-flex align-items-center gap-2';

                    const badge = document.createElement('span');
                    badge.className = 'pk-stamp ' + roleClass;
                    badge.textContent = user.role;

                    const name = document.createElement('span');
                    name.className = 'small fw-semibold d-none d-sm-inline';
                    name.textContent = user.name;

                    const btnOut = document.createElement('button');
                    btnOut.type = 'button';
                    btnOut.className = 'btn btn-pk btn-pk-light btn-sm';
                    btnOut.textContent = 'Keluar';
                    btnOut.addEventListener('click', logout);

                    info.appendChild(badge);
                    info.appendChild(name);
                    info.appendChild(btnOut);
                    area.appendChild(info);
                } else {
                    area.innerHTML = '<a href="{{ route('login') }}" class="btn btn-pk btn-pk-primary btn-sm">Masuk</a>';
                }
            }

            window.pangrok = {
                api,
                getSavedUser,
                getToken: () => localStorage.getItem(TOKEN_KEY),
                saveSession,
                clearSession,
                formatRupiah,
                escapeHtml,
                logout,
                renderAuthArea,
            };

            document.addEventListener('DOMContentLoaded', renderAuthArea);
        })();
    </script>

    @stack('scripts')
</body>
</html>
