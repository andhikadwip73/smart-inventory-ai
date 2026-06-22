@extends('layouts.app')

@section('title', 'Input Orders')
@section('page-label', 'Menu & Input')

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

    .alert-error {
        background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626;
        padding: 12px 16px; border-radius: 10px; font-size: 13px;
        margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
    }

    /* ===== LAYOUT ===== */
    .orders-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 20px;
        align-items: start;
    }

    /* ===== LEFT PANEL ===== */
    .left-panel {
        background: linear-gradient(145deg, #1E2050, #2A2D6E);
        border-radius: 20px;
        padding: 20px;
        color: white;
    }

    .search-box { position: relative; margin-bottom: 20px; }

    .search-box input {
        width: 100%;
        padding: 11px 16px 11px 42px;
        background: rgba(255,255,255,0.1);
        border: 1.5px solid rgba(255,255,255,0.15);
        border-radius: 12px;
        color: white;
        font-size: 13.5px;
        font-family: 'Inter', sans-serif;
        outline: none;
        transition: all 0.2s;
    }

    .search-box input::placeholder { color: rgba(255,255,255,0.4); }
    .search-box input:focus { border-color: #5B4FCF; background: rgba(255,255,255,0.15); }

    .search-box .search-icon {
        position: absolute; left: 14px; top: 50%;
        transform: translateY(-50%);
        color: rgba(255,255,255,0.4); font-size: 16px;
    }

    .section-title { font-size: 15px; font-weight: 700; color: white; margin-bottom: 12px; }

    .categories { display: flex; gap: 10px; margin-bottom: 20px; }

    .cat-btn {
        width: 48px; height: 48px;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.2);
        background: rgba(255,255,255,0.1);
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; cursor: pointer; transition: all 0.2s;
    }

    .cat-btn.active, .cat-btn:hover { border-color: #5B4FCF; background: #5B4FCF; }

    /* Menu Grid */
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }

    .menu-card {
        background: rgba(255,255,255,0.08);
        border: 1.5px solid rgba(255,255,255,0.1);
        border-radius: 14px;
        padding: 14px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
    }

    .menu-card:hover, .menu-card.selected {
        border-color: #5B4FCF;
        background: rgba(91,79,207,0.2);
    }

    .menu-card .menu-img { font-size: 38px; margin-bottom: 8px; display: block; }
    .menu-card .menu-name { font-size: 12px; font-weight: 600; color: white; margin-bottom: 4px; }
    .menu-card .menu-price { font-size: 11px; color: #4CD9C0; font-weight: 700; margin-bottom: 2px; }
    .menu-card .menu-stock { font-size: 10px; color: rgba(255,255,255,0.4); }
    .menu-card .menu-stok-val { font-size: 11px; font-weight: 600; color: rgba(255,255,255,0.7); }

    /* History Table */
    .history-table { width: 100%; border-collapse: collapse; }

    .history-table th {
        background: rgba(255,255,255,0.1);
        padding: 10px 14px;
        font-size: 12px; font-weight: 600;
        color: rgba(255,255,255,0.6); text-align: left;
    }

    .history-table th:first-child { border-radius: 8px 0 0 8px; }
    .history-table th:last-child  { border-radius: 0 8px 8px 0; }

    .history-table td {
        padding: 10px 14px; font-size: 12px;
        color: rgba(255,255,255,0.85);
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }

    .badge-completed { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background: #16A34A; color: white; }
    .badge-pending   { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background: #D97706; color: white; }

    /* ===== RIGHT PANEL (CART) ===== */
    .cart-panel {
        background: white;
        border-radius: 20px;
        padding: 20px;
        position: sticky;
        top: 80px;
    }

    .order-number {
        background: #6B7280;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
        margin-bottom: 16px;
    }

    .order-number .label { font-size: 11px; color: rgba(255,255,255,0.7); margin-bottom: 4px; }
    .order-number .number { font-size: 28px; font-weight: 800; color: white; letter-spacing: 1px; }

    .cart-title {
        font-size: 14px; font-weight: 700; color: #1A1A2E;
        margin-bottom: 14px;
        display: flex; align-items: center; gap: 8px;
    }

    .cart-items {
        display: flex; flex-direction: column; gap: 10px;
        margin-bottom: 16px; min-height: 80px;
    }

    .cart-item {
        display: flex; align-items: center; gap: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #F3F4F6;
    }

    .cart-item .item-img { font-size: 28px; flex-shrink: 0; }
    .cart-item .item-info { flex: 1; }
    .cart-item .item-name { font-size: 13px; font-weight: 600; color: #1A1A2E; }
    .cart-item .item-variant { font-size: 11px; color: #9CA3AF; }

    .cart-item .item-qty {
        display: flex; align-items: center; gap: 6px; margin-top: 4px;
    }

    .qty-btn {
        width: 22px; height: 22px; border-radius: 50%;
        border: 1.5px solid #E5E7EB; background: white;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 13px; color: #6B7280;
        transition: all 0.15s; line-height: 1;
    }

    .qty-btn:hover { background: #5B4FCF; color: white; border-color: #5B4FCF; }
    .qty-num { font-size: 13px; font-weight: 600; color: #1A1A2E; min-width: 16px; text-align: center; }

    .cart-divider { border: none; border-top: 1.5px dashed #E5E7EB; margin: 14px 0; }

    .cart-summary { font-size: 13px; color: #6B7280; margin-bottom: 8px; }
    .cart-summary-row { display: flex; justify-content: space-between; margin-bottom: 4px; }

    .cart-total {
        display: flex; justify-content: space-between; align-items: center;
        font-size: 14px; font-weight: 700; color: #1A1A2E; margin-top: 10px;
    }

    .cart-total .total-price { font-size: 15px; color: #5B4FCF; font-weight: 800; }

    .btn-confirm {
        width: 100%; margin-top: 16px; padding: 13px;
        background: #5B4FCF; color: white; border: none;
        border-radius: 12px; font-size: 14px; font-weight: 700;
        font-family: 'Inter', sans-serif; cursor: pointer; transition: all 0.2s;
    }

    .btn-confirm:hover {
        background: #4338CA; transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(91,79,207,0.3);
    }

    .empty-cart { text-align: center; color: #D1D5DB; font-size: 13px; padding: 20px 0; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="page-icon"><i class="bi bi-receipt"></i></div>
    <span class="page-title">Input Orders</span>
</div>

@if(session('success'))
<div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
@endif

<div class="orders-layout">

    <!-- LEFT -->
    <div class="left-panel">

        <div class="search-box">
            <i class="bi bi-search search-icon"></i>
            <input type="text" id="searchInput" placeholder="Search menu..." onkeyup="searchMenu()">
        </div>

        <div class="section-title">Categories</div>
        <div class="categories">
            <div class="cat-btn active" onclick="filterCategory('all', this)" title="Semua">🍽️</div>
            <div class="cat-btn" onclick="filterCategory('makanan', this)" title="Makanan">🍗</div>
            <div class="cat-btn" onclick="filterCategory('minuman', this)" title="Minuman">🧋</div>
        </div>

        <div class="section-title">Menu</div>
        <div class="menu-grid" id="menuGrid">
            @foreach($menus as $menu)
            <div class="menu-card"
                 data-id="{{ $menu->id }}"
                 data-nama="{{ $menu->nama_menu }}"
                 data-harga="{{ $menu->harga }}"
                 data-kategori="{{ strtolower($menu->kategori) }}"
                 onclick="addToCart(this)">
                <span class="menu-img">{{ strtolower($menu->kategori) == 'makanan' ? '🍗' : '🧋' }}</span>
                <div class="menu-name">{{ $menu->nama_menu }}</div>
                <div class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                <div class="menu-stock">Stok Tersisa</div>
                <div class="menu-stok-val">{{ $menu->stok }}</div>
            </div>
            @endforeach
        </div>

        <div class="section-title">Orders History</div>
        <table class="history-table">
            <thead>
                <tr>
                    <th>Orders</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orderHistory as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->jumlah }}</td>
                    <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:rgba(255,255,255,0.3);padding:16px;">
                        Belum ada history
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <!-- RIGHT: Cart -->
    <div class="cart-panel">
        <form id="orderForm" action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div id="hiddenItems"></div>

            <div class="order-number">
                <div class="label">Number of Orders</div>
                <div class="number">#{{ $nextNumber }}</div>
            </div>

            <div class="cart-title">
                <i class="bi bi-cart3"></i> Cart
            </div>

            <div class="cart-items" id="cartItems">
                <div class="empty-cart">
                    <i class="bi bi-cart-x" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                    Belum ada item
                </div>
            </div>

            <hr class="cart-divider">

            <div class="cart-summary" id="cartSummary"></div>

            <div class="cart-total">
                <span>Total</span>
                <span class="total-price" id="cartTotal">Rp 0</span>
            </div>

            <button type="button" class="btn-confirm" onclick="confirmOrder()">
                Confirm Orders
            </button>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    let cart = {};

    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function addToCart(el) {
        const id       = el.dataset.id;
        const nama     = el.dataset.nama;
        const harga    = parseInt(el.dataset.harga);
        const kategori = el.dataset.kategori;

        if (cart[id]) {
            cart[id].qty++;
        } else {
            cart[id] = { nama, harga, kategori, qty: 1 };
        }
        renderCart();
    }

    function changeQty(id, delta) {
        if (!cart[id]) return;
        cart[id].qty += delta;
        if (cart[id].qty <= 0) delete cart[id];
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cartItems');
        const summary   = document.getElementById('cartSummary');
        const totalEl   = document.getElementById('cartTotal');
        const keys      = Object.keys(cart);

        if (keys.length === 0) {
            container.innerHTML = `<div class="empty-cart">
                <i class="bi bi-cart-x" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                Belum ada item</div>`;
            summary.innerHTML   = '';
            totalEl.textContent = 'Rp 0';
            return;
        }

        let html    = '';
        let sumHtml = '';
        let total   = 0;

        keys.forEach(id => {
            const item     = cart[id];
            const subtotal = item.harga * item.qty;
            total         += subtotal;
            const img      = item.kategori === 'makanan' ? '🍗' : '🧋';

            html += `
            <div class="cart-item">
                <div class="item-img">${img}</div>
                <div class="item-info">
                    <div class="item-name">${item.nama}</div>
                    <div class="item-variant">${formatRupiah(item.harga)}</div>
                    <div class="item-qty">
                        <button class="qty-btn" type="button" onclick="changeQty('${id}', -1)">−</button>
                        <span class="qty-num">${item.qty}</span>
                        <button class="qty-btn" type="button" onclick="changeQty('${id}', +1)">+</button>
                    </div>
                </div>
            </div>`;

            sumHtml += `<div class="cart-summary-row">
                <span>${item.nama}</span>
                <span>${item.qty} × ${formatRupiah(item.harga)}</span>
            </div>`;
        });

        container.innerHTML = html;
        summary.innerHTML   = `
            <div class="cart-summary-row" style="font-weight:600;color:#374151;margin-bottom:6px;">
                <span>Item</span><span>Qty × Harga</span>
            </div>${sumHtml}`;
        totalEl.textContent = formatRupiah(total);
    }

    function searchMenu() {
        const val = document.getElementById('searchInput').value.toLowerCase();
        document.querySelectorAll('.menu-card').forEach(c => {
            c.style.display = c.dataset.nama.toLowerCase().includes(val) ? '' : 'none';
        });
    }

    function filterCategory(cat, btn) {
        document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.menu-card').forEach(c => {
            c.style.display = (cat === 'all' || c.dataset.kategori.includes(cat)) ? '' : 'none';
        });
    }

    function confirmOrder() {
        if (Object.keys(cart).length === 0) {
            alert('Tambahkan menu ke cart dulu!');
            return;
        }

        const hidden = document.getElementById('hiddenItems');
        hidden.innerHTML = '';
        let index = 0;

        Object.keys(cart).forEach(id => {
            hidden.innerHTML += `
                <input type="hidden" name="items[${index}][menu_id]" value="${id}">
                <input type="hidden" name="items[${index}][jumlah]" value="${cart[id].qty}">
            `;
            index++;
        });

        document.getElementById('orderForm').submit();
    }
</script>
@endpush