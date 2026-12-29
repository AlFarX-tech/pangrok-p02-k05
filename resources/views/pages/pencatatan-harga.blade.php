@extends('layouts.app')

@section('title', 'Transaksi Pencatatan Harga — PANGROK')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 border-bottom border-dark pb-3">
        <div>
            <span class="badge bg-danger text-uppercase mb-1">Role C • Transaksi</span>
            <h2 class="fw-bold mb-0">Pencatatan Harga Pangan</h2>
            <p class="text-muted mb-0 small">Input, kelola, dan validasi transaksi harga komoditas per pasar & tanggal.</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ url('/dashboard') }}" class="btn btn-outline-dark btn-sm">← Kembali ke Dashboard</a>
        </div>
    </div>

    {{-- Alert Status / Pesan Penolakan --}}
    <div id="alertBox" class="alert d-none border border-dark" role="alert"></div>

    {{-- OBJEK KLIK 6: Ringkasan Perbandingan Cepat --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-dark h-100 cursor-pointer" onclick="loadTransaksi('desc')" style="cursor:pointer;">
                <div class="card-body">
                    <div class="small text-muted text-uppercase fw-bold">Total Transaksi</div>
                    <h4 class="fw-bold mb-0" id="statTotal">-</h4>
                    <small class="text-decoration-underline">Klik urut terbaru</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-dark h-100" onclick="loadTransaksi('harga_asc')" style="cursor:pointer;">
                <div class="card-body">
                    <div class="small text-muted text-uppercase fw-bold">Harga Terendah</div>
                    <h4 class="fw-bold text-success mb-0" id="statMin">-</h4>
                    <small class="text-decoration-underline">Klik urut termurah</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-dark h-100" onclick="loadTransaksi('harga_desc')" style="cursor:pointer;">
                <div class="card-body">
                    <div class="small text-muted text-uppercase fw-bold">Harga Tertinggi</div>
                    <h4 class="fw-bold text-danger mb-0" id="statMax">-</h4>
                    <small class="text-decoration-underline">Klik urut termahal</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-dark h-100">
                <div class="card-body">
                    <div class="small text-muted text-uppercase fw-bold">Rata-rata Harga</div>
                    <h4 class="fw-bold mb-0" id="statAvg">-</h4>
                    <small class="text-muted">Berdasarkan filter aktif</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- OBJEK KLIK 1: Form Input Transaksi Baru --}}
        <div class="col-lg-4">
            <div class="card border-dark">
                <div class="card-header bg-dark text-white fw-bold">
                    1. Input Transaksi Baru
                </div>
                <div class="card-body">
                    <form id="formCreate">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Pasar</label>
                            <select id="createPasar" class="form-select border-dark" required>
                                <option value="">-- Memuat pasar... --</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Komoditas</label>
                            <select id="createKomoditas" class="form-select border-dark" required>
                                <option value="">-- Memuat komoditas... --</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Tanggal</label>
                            <input type="date" id="createTanggal" class="form-control border-dark" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Harga (Rp)</label>
                            <input type="number" id="createHarga" class="form-control border-dark" placeholder="Contoh: 50000" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-bold">Simpan Transaksi</button>
                    </form>
                </div>
            </div>

            {{-- Panel Debug Respons JSON --}}
            <div class="card border-dark mt-3">
                <div class="card-header bg-light border-bottom border-dark fw-bold small">
                    Respons JSON Terakhir (Axios)
                </div>
                <div class="card-body p-2">
                    <pre id="jsonViewer" class="mb-0 small" style="max-height: 220px; overflow-y: auto; font-size: 0.75rem;">Menunggu request API...</pre>
                </div>
            </div>
        </div>

        {{-- OBJEK KLIK 2, 3, 4, 5: Filter + Tabel Riwayat + Aksi --}}
        <div class="col-lg-8">
            <div class="card border-dark mb-3">
                <div class="card-header bg-light border-bottom border-dark fw-bold">
                    3. Filter Multi-Parameter
                </div>
                <div class="card-body">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small mb-1">Pasar</label>
                            <select id="filterPasar" class="form-select form-select-sm border-dark">
                                <option value="">Semua Pasar</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small mb-1">Komoditas</label>
                            <select id="filterKomoditas" class="form-select form-select-sm border-dark">
                                <option value="">Semua Komoditas</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small mb-1">Tanggal</label>
                            <input type="date" id="filterTanggal" class="form-control form-control-sm border-dark">
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="button" class="btn btn-dark btn-sm w-100" onclick="loadTransaksi()">Filter</button>
                            <button type="button" class="btn btn-outline-dark btn-sm" onclick="resetFilter()">↺</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-dark">
                <div class="card-header bg-dark text-white fw-bold">
                    2. Tabel Riwayat Harga (Klik Detail / Edit / Hapus)
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0 align-middle small">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Pasar</th>
                                <th>Komoditas</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Aksi (4 & 5)</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Memuat data transaksi...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Sub-klik Detail --}}
            <div id="detailCard" class="card border-dark mt-3 d-none">
                <div class="card-header bg-warning fw-bold d-flex justify-content-between align-items-center">
                    <span>Detail Transaksi Harga</span>
                    <button type="button" class="btn-close btn-sm" onclick="document.getElementById('detailCard').classList.add('d-none')"></button>
                </div>
                <div class="card-body small" id="detailContent"></div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit (OBJEK KLIK 4) --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-dark">
            <div class="modal-header bg-dark text-white">
                <h6 class="modal-title fw-bold">4. Edit Transaksi Harga</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEdit">
                <div class="modal-body">
                    <input type="hidden" id="editId">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Pasar</label>
                        <select id="editPasar" class="form-select border-dark" required></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Komoditas</label>
                        <select id="editKomoditas" class="form-select border-dark" required></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tanggal</label>
                        <input type="date" id="editTanggal" class="form-control border-dark" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Harga (Rp)</label>
                        <input type="number" id="editHarga" class="form-control border-dark" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const token = localStorage.getItem('token') || sessionStorage.getItem('token');
if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}
axios.defaults.headers.common['Accept'] = 'application/json';

const rupiah = (n) => n != null ? 'Rp' + Number(n).toLocaleString('id-ID') : '-';
let editModalInstance = null;

function showJson(obj) {
    document.getElementById('jsonViewer').textContent = JSON.stringify(obj, null, 2);
}

function showAlert(msg, type = 'success') {
    const box = document.getElementById('alertBox');
    box.className = `alert alert-${type} border border-dark`;
    box.textContent = msg;
    box.classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function loadMasterDropdowns() {
    try {
        const [resPasar, resKomoditas] = await Promise.all([
            axios.get('/api/pasar'),
            axios.get('/api/komoditas')
        ]);
        const pasars = resPasar.data.data || resPasar.data;
        const komoditas = resKomoditas.data.data || resKomoditas.data;

        const pasarOpts = pasars.map(p => `<option value="${p.id}">${p.nama_pasar}</option>`).join('');
        const komOpts = komoditas.map(k => `<option value="${k.id}">${k.nama_komoditas} (${k.satuan})</option>`).join('');

        document.getElementById('createPasar').innerHTML = '<option value="">-- Pilih Pasar --</option>' + pasarOpts;
        document.getElementById('filterPasar').innerHTML = '<option value="">Semua Pasar</option>' + pasarOpts;
        document.getElementById('editPasar').innerHTML = pasarOpts;

        document.getElementById('createKomoditas').innerHTML = '<option value="">-- Pilih Komoditas --</option>' + komOpts;
        document.getElementById('filterKomoditas').innerHTML = '<option value="">Semua Komoditas</option>' + komOpts;
        document.getElementById('editKomoditas').innerHTML = komOpts;
    } catch (err) {
        showAlert('Gagal memuat data master pasar/komoditas. Pastikan sudah login.', 'danger');
    }
}

async function loadTransaksi(sort = 'desc') {
    const params = {
        pasar_id: document.getElementById('filterPasar').value,
        komoditas_id: document.getElementById('filterKomoditas').value,
        tanggal: document.getElementById('filterTanggal').value,
        sort: sort
    };
    try {
        const res = await axios.get('/api/pencatatan-harga', { params });
        showJson(res.data);

        const s = res.data.summary;
        document.getElementById('statTotal').textContent = s.total_transaksi;
        document.getElementById('statMin').textContent = rupiah(s.harga_terendah);
        document.getElementById('statMax').textContent = rupiah(s.harga_tertinggi);
        document.getElementById('statAvg').textContent = rupiah(s.rata_rata);

        const rows = res.data.data;
        const tbody = document.getElementById('tableBody');
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data transaksi.</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map(r => `
            <tr>
                <td>${r.tanggal}</td>
                <td>${r.pasar?.nama_pasar || r.pasar_id}</td>
                <td>${r.komoditas?.nama_komoditas || r.komoditas_id}</td>
                <td class="text-end fw-bold" style="font-variant-numeric: tabular-nums;">${rupiah(r.harga)}</td>
                <td class="text-center">
                    <button class="btn btn-outline-dark btn-sm py-0 px-2" onclick="viewDetail(${r.id})">Detail</button>
                    <button class="btn btn-outline-primary btn-sm py-0 px-2" onclick='openEdit(${JSON.stringify(r)})'>Edit</button>
                    <button class="btn btn-outline-danger btn-sm py-0 px-2" onclick="deleteTransaksi(${r.id})">Hapus</button>
                </td>
            </tr>
        `).join('');
    } catch (err) {
        showJson(err.response?.data || { error: err.message });
        showAlert(err.response?.data?.message || 'Gagal memuat transaksi.', 'danger');
    }
}

function resetFilter() {
    document.getElementById('filterPasar').value = '';
    document.getElementById('filterKomoditas').value = '';
    document.getElementById('filterTanggal').value = '';
    loadTransaksi();
}

async function viewDetail(id) {
    try {
        const res = await axios.get(`/api/pencatatan-harga/${id}`);
        showJson(res.data);
        const d = res.data.data;
        document.getElementById('detailContent').innerHTML = `
            <div class="row g-2">
                <div class="col-6"><strong>ID Transaksi:</strong> #${d.id}</div>
                <div class="col-6"><strong>Tanggal:</strong> ${d.tanggal}</div>
                <div class="col-6"><strong>Pasar:</strong> ${d.pasar?.nama_pasar} (${d.pasar?.kecamatan || '-'})</div>
                <div class="col-6"><strong>Komoditas:</strong> ${d.komoditas?.nama_komoditas} (${d.komoditas?.satuan})</div>
                <div class="col-6"><strong>Harga:</strong> <span class="fw-bold">${rupiah(d.harga)}</span></div>
                <div class="col-6"><strong>Petugas:</strong> ${d.user?.name || d.user?.email || '-'}</div>
            </div>
        `;
        document.getElementById('detailCard').classList.remove('d-none');
    } catch (err) {
        showAlert('Gagal memuat detail transaksi.', 'danger');
    }
}

document.getElementById('formCreate').addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
        const payload = {
            pasar_id: Number(document.getElementById('createPasar').value),
            komoditas_id: Number(document.getElementById('createKomoditas').value),
            tanggal: document.getElementById('createTanggal').value,
            harga: Number(document.getElementById('createHarga').value),
        };
        const res = await axios.post('/api/pencatatan-harga', payload);
        showJson(res.data);
        showAlert(res.data.message, 'success');
        document.getElementById('createHarga').value = '';
        loadTransaksi();
    } catch (err) {
        const data = err.response?.data || {};
        showJson(data);
        const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Transaksi ditolak.');
        showAlert(firstErr, 'danger');
    }
});

function openEdit(r) {
    document.getElementById('editId').value = r.id;
    document.getElementById('editPasar').value = r.pasar_id;
    document.getElementById('editKomoditas').value = r.komoditas_id;
    document.getElementById('editTanggal').value = r.tanggal;
    document.getElementById('editHarga').value = r.harga;
    if (!editModalInstance) {
        editModalInstance = new bootstrap.Modal(document.getElementById('editModal'));
    }
    editModalInstance.show();
}

document.getElementById('formEdit').addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('editId').value;
    try {
        const payload = {
            pasar_id: Number(document.getElementById('editPasar').value),
            komoditas_id: Number(document.getElementById('editKomoditas').value),
            tanggal: document.getElementById('editTanggal').value,
            harga: Number(document.getElementById('editHarga').value),
        };
        const res = await axios.put(`/api/pencatatan-harga/${id}`, payload);
        showJson(res.data);
        showAlert(res.data.message, 'success');
        editModalInstance.hide();
        loadTransaksi();
    } catch (err) {
        const data = err.response?.data || {};
        showJson(data);
        const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Perubahan ditolak.');
        showAlert(firstErr, 'danger');
    }
});

async function deleteTransaksi(id) {
    if (!confirm('Yakin ingin menghapus transaksi harga ini?')) return;
    try {
        const res = await axios.delete(`/api/pencatatan-harga/${id}`);
        showJson(res.data);
        showAlert(res.data.message, 'success');
        loadTransaksi();
    } catch (err) {
        const data = err.response?.data || {};
        showJson(data);
        showAlert(data.message || 'Gagal menghapus transaksi.', 'danger');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('createTanggal').valueAsDate = new Date();
    loadMasterDropdowns();
    loadTransaksi();
});
</script>
@endsection