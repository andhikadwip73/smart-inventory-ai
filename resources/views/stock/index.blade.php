@extends('layouts.app')

@section('title', 'Stock')
@section('page-label', 'Stock')

@push('styles')
<style>
    .page-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }

    .page-icon {
        width: 44px; height: 44px;
        background: linear-gradient(135deg, #5B4FCF, #7B6FE0);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; color: white;
    }

    .page-title { font-size: 22px; font-weight: 700; color: #1A1A2E; }

    .alert-success {
        background: #DCFCE7; border: 1px solid #BBF7D0; color: #16A34A;
        padding: 12px 16px; border-radius: 10px; font-size: 13px;
        margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
    }

    /* ===== STOCK TABLE ===== */
    .stock-table-card {
        background: linear-gradient(145deg, #1E2050, #2A2D6E);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 28px;
    }

    .stock-table { width: 100%; border-collapse: collapse; }

    .stock-table thead tr { background: rgba(255,255,255,0.08); }

    .stock-table th {
        padding: 14px 18px;
        font-size: 12px; font-weight: 600;
        color: rgba(255,255,255,0.5);
        text-align: left;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }

    .stock-table td {
        padding: 13px 18px;
        font-size: 13px;
        color: rgba(255,255,255,0.85);
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .stock-table tr:last-child td { border-bottom: none; }
    .stock-table tbody tr:hover { background: rgba(255,255,255,0.03); }

    .badge-aman {
        padding: 4px 12px; border-radius: 20px;
        font-size: 11px; font-weight: 600;
        background: rgba(34,197,94,0.2); color: #4ADE80;
    }

    .badge-tidak-aman {
        padding: 4px 12px; border-radius: 20px;
        font-size: 11px; font-weight: 600;
        background: rgba(239,68,68,0.2); color: #FCA5A5;
    }

    .btn-edit-row {
        width: 30px; height: 30px; border-radius: 8px;
        background: rgba(255,255,255,0.1); border: none;
        color: rgba(255,255,255,0.6);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 14px; transition: all 0.2s;
    }

    .btn-edit-row:hover { background: #5B4FCF; color: white; }

    /* ===== SECTION TITLE ===== */
    .section-title {
        display: flex; align-items: center; gap: 12px; margin-bottom: 18px;
    }

    .section-title .icon {
        width: 36px; height: 36px;
        background: linear-gradient(135deg, #5B4FCF, #7B6FE0);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; color: white;
    }

    .section-title span { font-size: 18px; font-weight: 700; color: #1A1A2E; }

    /* ===== STOK BESOK GRID ===== */
    .stok-besok-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    /* ===== AI CARD ===== */
    .ai-stok-card {
        background: #F4F5FA;
        border-radius: 18px;
        padding: 20px;
    }

    .card-badge-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .ai-badge-label {
        background: #1A1A2E;
        color: white;
        font-size: 11px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .akurasi-badge {
        font-size: 12px;
        font-weight: 600;
        color: #4CD9C0;
        background: rgba(76,217,192,0.12);
        padding: 4px 10px;
        border-radius: 20px;
    }

    /* Prediksi list */
    .prediksi-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 16px;
        max-height: 200px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .prediksi-list::-webkit-scrollbar { width: 4px; }
    .prediksi-list::-webkit-scrollbar-track { background: #E5E7EB; border-radius: 4px; }
    .prediksi-list::-webkit-scrollbar-thumb { background: #C4C8D4; border-radius: 4px; }

    .prediksi-item {
        display: flex;
        align-items: center;
        gap: 10px;
        background: white;
        border-radius: 10px;
        padding: 10px 14px;
    }

    .prediksi-item .p-img { font-size: 24px; flex-shrink: 0; }

    .prediksi-item .p-info { flex: 1; }
    .prediksi-item .p-name { font-size: 12px; font-weight: 600; color: #1A1A2E; }
    .prediksi-item .p-kat  { font-size: 10px; color: #9CA3AF; }

    .prediksi-item .p-qty {
        font-size: 16px; font-weight: 800; color: #5B4FCF;
        flex-shrink: 0;
    }

    .prediksi-item .p-unit { font-size: 10px; color: #9CA3AF; text-align: right; }

    .card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 14px;
        border-top: 1px solid #E5E7EB;
    }

    .stok-total { font-size: 14px; color: #6B7280; }
    .stok-total span { font-size: 20px; font-weight: 800; color: #1A1A2E; margin-left: 6px; }

    .btn-terapkan {
        padding: 10px 24px;
        background: linear-gradient(135deg, #5B4FCF, #7B6FE0);
        color: white; border: none;
        border-radius: 10px; font-size: 13px; font-weight: 700;
        font-family: 'Inter', sans-serif;
        cursor: pointer; transition: all 0.2s;
    }

    .btn-terapkan:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(91,79,207,0.3);
    }

    /* ===== CUSTOM CARD ===== */
    .custom-stok-card {
        background: #F4F5FA;
        border-radius: 18px;
        padding: 20px;
    }

    .custom-badge-label {
        background: #1A1A2E;
        color: white;
        font-size: 11px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 16px;
    }

    .custom-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 16px;
        max-height: 200px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .custom-list::-webkit-scrollbar { width: 4px; }
    .custom-list::-webkit-scrollbar-track { background: #E5E7EB; border-radius: 4px; }
    .custom-list::-webkit-scrollbar-thumb { background: #C4C8D4; border-radius: 4px; }

    .custom-item {
        display: flex;
        align-items: center;
        gap: 10px;
        background: white;
        border-radius: 10px;
        padding: 10px 14px;
    }

    .custom-item .c-img { font-size: 24px; flex-shrink: 0; }
    .custom-item .c-info { flex: 1; }
    .custom-item .c-name { font-size: 12px; font-weight: 600; color: #1A1A2E; }
    .custom-item .c-kat  { font-size: 10px; color: #9CA3AF; }

    .qty-control {
        display: flex; align-items: center; gap: 6px; flex-shrink: 0;
    }

    .qty-btn-c {
        width: 24px; height: 24px; border-radius: 50%;
        border: 1.5px solid #E5E7EB; background: white;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 13px; color: #6B7280;
        transition: all 0.15s; line-height: 1;
    }

    .qty-btn-c:hover { background: #5B4FCF; color: white; border-color: #5B4FCF; }

    .qty-num-c {
        font-size: 14px; font-weight: 700; color: #1A1A2E;
        min-width: 28px; text-align: center;
    }

    /* ===== MODAL EDIT ===== */
    .modal-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,0.5); z-index: 999;
        align-items: center; justify-content: center;
    }

    .modal-overlay.show { display: flex; }

    .modal-box {
        background: white; border-radius: 18px;
        padding: 28px; width: 420px; max-width: 95vw;
    }

    .modal-title { font-size: 16px; font-weight: 700; color: #1A1A2E; margin-bottom: 20px; }

    .form-group { margin-bottom: 14px; }

    .form-label {
        display: block; font-size: 12px; font-weight: 600;
        color: #374151; margin-bottom: 6px;
    }

    .form-control {
        width: 100%; padding: 9px 12px;
        border: 1.5px solid #E5E7EB; border-radius: 8px;
        font-size: 13px; font-family: 'Inter', sans-serif;
        outline: none; transition: all 0.2s;
    }

    .form-control:focus { border-color: #5B4FCF; }

    .modal-footer { display: flex; gap: 10px; margin-top: 20px; }

    .btn-cancel {
        flex: 1; padding: 10px; border: 1.5px solid #E5E7EB;
        background: white; border-radius: 10px; font-size: 13px;
        font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif;
        color: #6B7280;
    }

    .btn-save {
        flex: 1; padding: 10px;
        background: linear-gradient(135deg, #5B4FCF, #7B6FE0);
        color: white; border: none; border-radius: 10px;
        font-size: 13px; font-weight: 700; cursor: pointer;
        font-family: 'Inter', sans-serif;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="page-icon"><i class="bi bi-box-seam"></i></div>
    <span class="page-title">Stock</span>
</div>

@if(session('success'))
<div class="alert-success">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

<!-- STOCK TABLE -->
<div class="stock-table-card">
    <table class="stock-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Menu</th>
                <th>Kategori</th>
                <th>Stok Saat Ini</th>
                <th>Minimum</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $menu)
            <tr>
                <td>{{ str_pad($menu->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td><strong>{{ $menu->nama_menu }}</strong></td>
                <td>{{ $menu->kategori }}</td>
                <td>{{ $menu->stok }}</td>
                <td>{{ $menu->stok_minimum }}</td>
                <td>
                    @if($menu->stok >= $menu->stok_minimum)
                        <span class="badge-aman">Aman</span>
                    @else
                        <span class="badge-tidak-aman">Tidak Aman</span>
                    @endif
                </td>
                <td>
                    <button class="btn-edit-row"
                        data-id="{{ $menu->id }}"
                        data-nama="{{ $menu->nama_menu }}"
                        data-kategori="{{ $menu->kategori }}"
                        data-harga="{{ $menu->harga }}"
                        data-stok="{{ $menu->stok }}"
                        data-minimum="{{ $menu->stok_minimum }}"
                        onclick="openEdit(this)">
                        <i class="bi bi-pencil"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:rgba(255,255,255,0.4);padding:20px;">
                    Belum ada data menu
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- BUAT STOK BESOK -->
<div class="section-title">
    <div class="icon"><i class="bi bi-box-seam"></i></div>
    <span>Buat Stok Besok</span>
</div>

<div class="stok-besok-grid">

    <!-- AI Recommendation -->
    <div class="ai-stok-card">
        <div class="card-badge-header">
            <span class="ai-badge-label">⭐ AI Recommendation</span>
            <span class="akurasi-badge">Akurasi {{ $akurasi }}%</span>
        </div>

        <div class="prediksi-list">
            @foreach($prediksiItems as $item)
            <div class="prediksi-item">
                <div class="p-img">
                    {{ str_contains(strtolower($item->nama ?? ''), 'es') || str_contains(strtolower($item->nama ?? ''), 'teh') || str_contains(strtolower($item->nama ?? ''), 'air') || str_contains(strtolower($item->nama ?? ''), 'jeruk') ? '🧋' : '🍗' }}
                </div>
                <div class="p-info">
                    <div class="p-name">{{ $item->nama }}</div>
                    <div class="p-kat">{{ $item->kategori ?? '' }}</div>
                </div>
                <div>
                    <div class="p-qty">{{ $item->jumlah }}</div>
                    <div class="p-unit">porsi</div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="card-footer">
            <div class="stok-total">
                Total : <span>{{ collect($prediksiItems)->sum('jumlah') }}</span>
            </div>
            <form method="POST" action="{{ route('stock.apply-ai') }}">
                @csrf
                <button type="submit" class="btn-terapkan">Terapkan</button>
            </form>
        </div>
    </div>

    <!-- Custom -->
    <div class="custom-stok-card">
        <div class="custom-badge-label">Custom</div>

        <form method="POST" action="{{ route('stock.apply-custom') }}" id="customForm">
            @csrf
            <div class="custom-list">
                @foreach($menus as $menu)
                <div class="custom-item">
                    <div class="c-img">{{ strtolower($menu->kategori) == 'makanan' ? '🍗' : '🧋' }}</div>
                    <div class="c-info">
                        <div class="c-name">{{ $menu->nama_menu }}</div>
                        <div class="c-kat">{{ $menu->kategori }}</div>
                    </div>
                    <div class="qty-control">
                        <button type="button" class="qty-btn-c"
                            onclick="changeCustom({{ $menu->id }}, -1)">−</button>
                        <span class="qty-num-c" id="qty_{{ $menu->id }}">{{ $menu->stok }}</span>
                        <button type="button" class="qty-btn-c"
                            onclick="changeCustom({{ $menu->id }}, +1)">+</button>
                        <input type="hidden" name="stok_custom[{{ $menu->id }}]"
                               id="input_{{ $menu->id }}" value="{{ $menu->stok }}">
                    </div>
                </div>
                @endforeach
            </div>

            <div class="card-footer">
                <div class="stok-total">
                    Total : <span id="customTotal">{{ $menus->sum('stok') }}</span>
                </div>
                <button type="submit" class="btn-terapkan">Terapkan</button>
            </div>
        </form>
    </div>

</div>

<!-- MODAL EDIT -->
<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <div class="modal-title"><i class="bi bi-pencil-square" style="color:#5B4FCF"></i> Edit Menu & Stok</div>
        <form method="POST" id="editForm">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label class="form-label">Nama Menu</label>
                <input type="text" name="nama_menu" id="editNama" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="kategori" id="editKategori" class="form-control">
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" id="editHarga" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Stok Saat Ini</label>
                <input type="number" name="stok" id="editStok" class="form-control" min="0">
            </div>
            <div class="form-group">
                <label class="form-label">Stok Minimum</label>
                <input type="number" name="stok_minimum" id="editMinimum" class="form-control" min="0">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEdit()">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ===== MODAL =====
    function openEdit(btn) {
        document.getElementById('editNama').value     = btn.dataset.nama;
        document.getElementById('editKategori').value = btn.dataset.kategori;
        document.getElementById('editHarga').value    = btn.dataset.harga;
        document.getElementById('editStok').value     = btn.dataset.stok;
        document.getElementById('editMinimum').value  = btn.dataset.minimum;
        document.getElementById('editForm').action    = `/stock/${btn.dataset.id}`;
        document.getElementById('editModal').classList.add('show');
    }

    function closeEdit() {
        document.getElementById('editModal').classList.remove('show');
    }

    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeEdit();
    });

    // ===== CUSTOM QTY =====
    let customQty = {};

    document.querySelectorAll('[id^="qty_"]').forEach(el => {
        const id = el.id.replace('qty_', '');
        customQty[id] = parseInt(el.textContent) || 0;
    });

    function changeCustom(id, delta) {
        customQty[id] = Math.max(0, (customQty[id] || 0) + delta);
        document.getElementById('qty_' + id).textContent = customQty[id];
        document.getElementById('input_' + id).value     = customQty[id];
        updateTotal();
    }

    function updateTotal() {
        const total = Object.values(customQty).reduce((a, b) => a + b, 0);
        document.getElementById('customTotal').textContent = total;
    }
</script>
@endpush