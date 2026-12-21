@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="pk-card p-4">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <span class="pk-stamp pk-stamp-mustard">Placeholder Modul</span>
        <span class="pk-stamp pk-stamp-paper">PIC: {{ $pic }}</span>
        <span class="pk-stamp pk-stamp-ink">{{ $branch }}</span>
    </div>

    <h1 class="pk-display fs-2 mb-2">{{ $title }}</h1>
    <p class="pk-muted mb-3">{{ $deskripsi }}</p>

    <div class="pk-card-flat p-3 mb-3">
        <div class="small fw-bold text-uppercase mb-1">Endpoint API Terkait</div>
        <code class="pk-mono text-dark fs-6">{{ $endpoint }}</code>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <button type="button" id="btn-test-get" class="btn btn-pk btn-pk-dark btn-sm">
            Uji GET {{ $endpoint }}
        </button>
        @if ($endpoint !== '/api/rekap')
            <button type="button" id="btn-test-post" class="btn btn-pk btn-pk-primary btn-sm">
                Uji POST {{ $endpoint }} (Cek Role 403)
            </button>
        @endif
        <a href="{{ route('dashboard') }}" class="btn btn-pk btn-pk-light btn-sm">Kembali ke Ringkasan</a>
    </div>

    <div id="test-output" class="d-none">
        <div class="small fw-bold text-uppercase mb-1">Respons API (<span id="test-status" class="pk-mono"></span>)</div>
        <pre id="test-json" class="pk-card-flat p-3 pk-mono small mb-0" style="overflow-x: auto; max-height: 320px;"></pre>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const endpoint = @json($endpoint).replace(/^\/api/, '');
        const output = document.getElementById('test-output');
        const statusEl = document.getElementById('test-status');
        const jsonEl = document.getElementById('test-json');

        function showResponse(status, data) {
            output.classList.remove('d-none');
            statusEl.textContent = 'HTTP ' + status;
            statusEl.className = 'pk-mono ' + (status === 403 || status === 401 ? 'text-danger fw-bold' : 'text-dark fw-bold');
            jsonEl.textContent = JSON.stringify(data, null, 2);
        }

        document.getElementById('btn-test-get').addEventListener('click', async function () {
            try {
                const res = await window.pangrok.api.get(endpoint);
                showResponse(res.status, res.data);
            } catch (err) {
                showResponse(err.response?.status || 0, err.response?.data || { message: 'Gagal terhubung.' });
            }
        });

        const btnPost = document.getElementById('btn-test-post');
        if (btnPost) {
            btnPost.addEventListener('click', async function () {
                try {
                    const res = await window.pangrok.api.post(endpoint, {});
                    showResponse(res.status, res.data);
                } catch (err) {
                    showResponse(err.response?.status || 0, err.response?.data || { message: 'Gagal terhubung.' });
                }
            });
        }
    });
</script>
@endpush
