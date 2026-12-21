@extends('layouts.app')

@section('title', 'Ringkasan')

@section('content')
{{-- Hero ringkas bertema zine --}}
<section class="pk-card p-4 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="pk-stamp pk-stamp-red">Fondasi Awal</span>
                <span class="pk-stamp pk-stamp-paper">Tema P02</span>
            </div>
            <h1 class="pk-display display-6 mb-2">Harga Pangan Jujur, Tercatat Harian.</h1>
            <p class="pk-muted mb-0">
                <strong>PANGROK (Pangan Rakyat OK)</strong> membantu petugas pasar tradisional mencatat harga harian dan memudahkan pimpinan memantau pergerakan harga tanpa ribet.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div id="hero-status" class="d-flex flex-column align-items-lg-end gap-2">
                <a href="{{ route('login') }}" class="btn btn-pk btn-pk-primary">Masuk Sekarang</a>
                <span class="small pk-muted">Butuh login untuk membaca endpoint API.</span>
            </div>
        </div>
    </div>
</section>

{{-- Ringkasan angka dari /api/rekap (saat sudah login) --}}
<section id="stats-section" class="row g-3 mb-4 d-none">
    <div class="col-12 col-md-4">
        <div class="pk-card-flat p-3">
            <div class="small fw-bold text-uppercase pk-muted">Total Komoditas</div>
            <div id="stat-komoditas" class="pk-display fs-2 pk-price mt-1">-</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="pk-card-flat p-3">
            <div class="small fw-bold text-uppercase pk-muted">Total Pasar</div>
            <div id="stat-pasar" class="pk-display fs-2 pk-price mt-1">-</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="pk-card-flat p-3">
            <div class="small fw-bold text-uppercase pk-muted">Total Pencatatan</div>
            <div id="stat-pencatatan" class="pk-display fs-2 pk-price mt-1">-</div>
        </div>
    </div>
</section>

{{-- Tabel harga awal dari DatabaseSeeder --}}
<section class="pk-card mb-4">
    <div class="pk-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>Catatan Harga Terbaru (Data Awal Seeder)</span>
        <span class="pk-mono small text-dark">GET /api/pencatatan-harga</span>
    </div>
    <div id="harga-container" class="p-3">
        <div class="pk-muted small mb-0">
            Silakan <a href="{{ route('login') }}" class="fw-bold text-dark">masuk terlebih dahulu</a> untuk memuat data harga dari REST API.
        </div>
    </div>
</section>

{{-- Peta pembagian tugas Kelompok 5 Kelas A1 --}}
<section class="pk-card-flat">
    <div class="pk-card-header">Peta Modul & Branch Kelompok 5 (A1)</div>
    <div class="table-responsive">
        <table class="table pk-table">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Modul</th>
                    <th>Branch</th>
                    <th>Endpoint Utama</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-semibold">Muhammad Al Faruq</td>
                    <td>Fondasi, Auth, Middleware CheckRole &amp; UI Dasar</td>
                    <td><code class="pk-mono text-dark">main</code></td>
                    <td><code class="pk-mono text-dark">/api/login</code>, <code class="pk-mono text-dark">/api/logout</code></td>
                </tr>
                <tr>
                    <td class="fw-semibold">Sarina</td>
                    <td><a href="{{ route('komoditas.index') }}" class="text-dark fw-semibold">Master Komoditas</a></td>
                    <td><code class="pk-mono text-dark">feat/komoditas</code></td>
                    <td><code class="pk-mono text-dark">/api/komoditas</code></td>
                </tr>
                <tr>
                    <td class="fw-semibold">Hilda</td>
                    <td><a href="{{ route('pasar.index') }}" class="text-dark fw-semibold">Master Pasar</a></td>
                    <td><code class="pk-mono text-dark">feat/pasar</code></td>
                    <td><code class="pk-mono text-dark">/api/pasar</code></td>
                </tr>
                <tr>
                    <td class="fw-semibold">Huzaifah</td>
                    <td><a href="{{ route('pencatatan-harga.index') }}" class="text-dark fw-semibold">Pencatatan Harga</a></td>
                    <td><code class="pk-mono text-dark">feat/pencatatan-harga</code></td>
                    <td><code class="pk-mono text-dark">/api/pencatatan-harga</code></td>
                </tr>
                <tr>
                    <td class="fw-semibold">Fahri</td>
                    <td><a href="{{ route('rekap.index') }}" class="text-dark fw-semibold">Rekap &amp; Perbandingan</a></td>
                    <td><code class="pk-mono text-dark">feat/rekap</code></td>
                    <td><code class="pk-mono text-dark">/api/rekap</code></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', async function () {
        const token = window.pangrok.getToken();
        const user = window.pangrok.getSavedUser();
        const heroStatus = document.getElementById('hero-status');
        const statsSection = document.getElementById('stats-section');
        const hargaContainer = document.getElementById('harga-container');

        if (!token || !user) return;

        // Perbarui area status hero saat sudah login
        const izinText = user.role === 'petugas'
            ? 'Akses penuh baca & tulis (master + transaksi).'
            : 'Akses baca saja (aksi tulis diblokir HTTP 403).';
        const badgeClass = user.role === 'petugas' ? 'pk-stamp-red' : 'pk-stamp-mustard';

        heroStatus.innerHTML =
            '<span class="pk-stamp ' + badgeClass + '">Login: ' + user.role + '</span>' +
            '<div class="small fw-semibold">' + user.name + '</div>' +
            '<div class="small pk-muted">' + izinText + '</div>';

        // Muat ringkasan dan catatan harga dari API
        try {
            const [rekapRes, hargaRes] = await Promise.all([
                window.pangrok.api.get('/rekap'),
                window.pangrok.api.get('/pencatatan-harga'),
            ]);

            const ringkasan = rekapRes.data.ringkasan || {};
            document.getElementById('stat-komoditas').textContent = ringkasan.total_komoditas ?? 0;
            document.getElementById('stat-pasar').textContent = ringkasan.total_pasar ?? 0;
            document.getElementById('stat-pencatatan').textContent = ringkasan.total_pencatatan ?? 0;
            statsSection.classList.remove('d-none');

            const rows = hargaRes.data.data || [];
            if (rows.length === 0) {
                hargaContainer.innerHTML = '<div class="pk-muted small">Belum ada data pencatatan harga.</div>';
                return;
            }

            let html = '<div class="table-responsive"><table class="table pk-table"><thead><tr>' +
                '<th>Tanggal</th><th>Pasar</th><th>Komoditas</th><th class="text-end">Harga</th><th>Pencatat</th>' +
                '</tr></thead><tbody>';

            rows.forEach(function (item) {
                const esc = window.pangrok.escapeHtml;
                const namaPasar = esc(item.pasar ? item.pasar.nama_pasar : '-');
                const namaKomoditas = esc(item.komoditas ? item.komoditas.nama_komoditas : '-');
                const satuan = item.komoditas ? '/' + esc(item.komoditas.satuan) : '';
                const pencatat = esc(item.user ? item.user.name : '-');

                html += '<tr>' +
                    '<td class="pk-mono">' + esc(item.tanggal) + '</td>' +
                    '<td class="fw-semibold">' + namaPasar + '</td>' +
                    '<td>' + namaKomoditas + ' <span class="pk-muted small">' + satuan + '</span></td>' +
                    '<td class="text-end pk-price">' + window.pangrok.formatRupiah(item.harga) + '</td>' +
                    '<td class="small pk-muted">' + pencatat + '</td>' +
                    '</tr>';
            });

            html += '</tbody></table></div>';
            hargaContainer.innerHTML = html;
        } catch (err) {
            if (err.response?.status === 401) {
                window.pangrok.clearSession();
                hargaContainer.innerHTML = '<div class="pk-alert pk-alert-error mb-0">Sesi login sudah tidak berlaku. Silakan <a href="{{ route('login') }}" class="fw-bold text-dark">login ulang</a>.</div>';
            } else {
                hargaContainer.innerHTML = '<div class="pk-alert pk-alert-error mb-0">Gagal memuat data dari API.</div>';
            }
        }
    });
</script>
@endpush
