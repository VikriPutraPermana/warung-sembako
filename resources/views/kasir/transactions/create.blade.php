@extends('layouts.app')

@section('title', 'Transaksi Baru')
@section('page-title', 'Input Transaksi Baru')

@push('styles')
<style>
    .product-card {
        cursor: pointer;
        transition: all 0.15s;
        border: 2px solid #dee2e6;
        border-radius: 10px;
        overflow: hidden;
        user-select: none;
    }
    .product-card:hover { border-color: #0d6efd; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(13,110,253,0.15); }
    .product-card.in-cart  { border-color: #198754; background: #f0fff4; }
    .product-card.out-stock { opacity: 0.45; cursor: not-allowed; }
    .product-card .prod-img { width:100%; height:90px; object-fit:cover; background:#f8f9fa; }
    .product-card .prod-body { padding: 6px 8px 8px; }
    .product-card .prod-name { font-size: 0.78rem; font-weight: 600; line-height: 1.2; margin-bottom: 2px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .product-card .prod-price { font-size: 0.8rem; color: #198754; font-weight: 700; }
    .product-card .prod-stock { font-size: 0.7rem; color: #6c757d; }
    .product-card .cart-badge { position:absolute; top:6px; right:6px;
        background:#198754; color:#fff; border-radius:50%; width:22px; height:22px;
        display:none; align-items:center; justify-content:center; font-size:0.72rem; font-weight:700; }
    .product-card.in-cart .cart-badge { display:flex; }

    .cat-tabs { display:flex; gap:6px; flex-wrap:wrap; margin-bottom:12px; }
    .cat-tab { padding: 5px 14px; border-radius: 20px; border: 1.5px solid #dee2e6;
        background:#fff; font-size:0.82rem; cursor:pointer; transition:all 0.15s; white-space:nowrap; }
    .cat-tab:hover { border-color:#0d6efd; color:#0d6efd; }
    .cat-tab.active { background:#0d6efd; color:#fff; border-color:#0d6efd; }

    #cart-section { position: sticky; top: 74px; }
    .cart-item-row td { vertical-align: middle; font-size: 0.85rem; }
    .qty-box { display:flex; align-items:center; gap:4px; }
    .qty-box input { width:48px; text-align:center; padding:2px 4px; font-size:0.85rem; }
    .qty-btn { width:26px; height:26px; padding:0; font-size:0.8rem; display:flex; align-items:center; justify-content:center; }

    #payDisplay { font-size:1.1rem; font-weight:700; color:#0d6efd; }
    #changeDisplay { font-size:1.1rem; font-weight:700; color:#198754; }
    .change-kurang { color: #dc3545 !important; }

    /* ── Floating cart button (mobile only) ── */
    #floatingCart {
        display: none;
        position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
        z-index: 1040; white-space: nowrap;
        box-shadow: 0 4px 16px rgba(25,135,84,0.4);
        border-radius: 50px; padding: 12px 24px;
        font-size: 0.95rem; font-weight: 700;
        animation: floatUp 0.25s ease;
    }
    @keyframes floatUp { from { opacity:0; transform:translateX(-50%) translateY(20px); } to { opacity:1; transform:translateX(-50%) translateY(0); } }

    @media (max-width: 991.98px) {
        #cart-section { position: static; }
        .product-card .prod-img { height: 80px; }
        /* Tambah padding bawah agar konten tidak tertutup floating btn */
        #cart-anchor { scroll-margin-top: 80px; }
    }
</style>
@endpush

@section('content')
<div class="row g-3">

    {{-- ===== KIRI: Daftar Produk ===== --}}
    <div class="col-lg-7">

        {{-- Search --}}
        <div class="mb-2">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" id="searchProduct" class="form-control"
                    placeholder="Ketik nama produk..." autofocus autocomplete="off">
                <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()" title="Hapus">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        {{-- Tab Kategori --}}
        <div class="cat-tabs" id="catTabs">
            <span class="cat-tab active" data-cat="semua">Semua</span>
            @foreach($categories as $cat)
                <span class="cat-tab" data-cat="{{ $cat }}">{{ $cat }}</span>
            @endforeach
        </div>

        {{-- Grid Produk --}}
        <div class="row g-2" id="productGrid">
            @forelse($products as $product)
            <div class="col-6 col-sm-4 col-md-3 product-wrapper"
                data-id="{{ $product->id }}"
                data-name="{{ strtolower($product->name) }}"
                data-cat="{{ $product->category }}">
                <div class="card product-card position-relative {{ $product->stock == 0 ? 'out-stock' : '' }}"
                    onclick="onProductClick({{ $product->id }}, {{ $product->stock == 0 ? 'true' : 'false' }})">
                    <div class="cart-badge" id="badge-{{ $product->id }}">0</div>
                    <img src="{{ $product->image_url }}"
                        alt="{{ $product->name }}" class="prod-img">
                    <div class="prod-body">
                        <div class="prod-name">{{ $product->name }}</div>
                        <div class="prod-price">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</div>
                        <div class="prod-stock">
                            @if($product->stock == 0)
                                <span class="text-danger">Stok habis</span>
                            @else
                                Stok: {{ $product->stock }} {{ $product->unit }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
                <div class="col-12"><div class="alert alert-warning">Tidak ada produk tersedia.</div></div>
            @endforelse
        </div>
        <div id="noResult" class="text-center text-muted py-4" style="display:none;">
            <i class="bi bi-search fs-3 d-block mb-2"></i>Produk tidak ditemukan.
        </div>
    </div>

    {{-- ===== KANAN: Keranjang & Bayar ===== --}}
    <div class="col-lg-5" id="cart-anchor">
        <div id="cart-section">
            <div class="card">
                <div class="card-header fw-semibold py-2" style="background:#198754;color:#fff;">
                    <i class="bi bi-cart3 me-1"></i>Keranjang
                    <span class="badge bg-white text-success ms-1" id="totalItemsBadge">0 item</span>
                </div>

                {{-- Kosong --}}
                <div id="cartEmpty" class="text-center py-4 text-muted">
                    <i class="bi bi-cart-x fs-2 d-block mb-1"></i>
                    Pilih produk untuk memulai
                </div>

                {{-- Tabel isi keranjang --}}
                <div id="cartFilled" style="display:none;">
                    <div style="max-height:300px;overflow-y:auto;">
                        <table class="table table-sm mb-0">
                            <thead class="table-light sticky-top">
                                <tr><th>Produk</th><th>Qty</th><th>Subtotal</th><th></th></tr>
                            </thead>
                            <tbody id="cartBody"></tbody>
                        </table>
                    </div>
                    <div class="px-3 py-2 border-top d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total:</span>
                        <span id="totalDisplay" class="fs-5 fw-bold text-success">Rp 0</span>
                    </div>
                </div>

                {{-- Form Pembayaran --}}
                <div id="cartFooter" class="card-footer" style="display:none;">
                    <form id="transactionForm" action="{{ route('kasir.transactions.store') }}" method="POST">
                        @csrf
                        <div id="hiddenItems"></div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold mb-1">Jumlah Bayar</label>
                            <div class="input-group">
                                <span class="input-group-text fw-bold">Rp</span>
                                <input type="text" id="payDisplay" class="form-control"
                                    placeholder="0" inputmode="numeric" autocomplete="off">
                                <input type="hidden" id="paymentInput" name="payment_amount">
                            </div>
                            {{-- Tombol cepat bayar --}}
                            <div class="d-flex gap-1 mt-2 flex-wrap" id="quickPayBtns" style="display:none!important;"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label mb-1">Kembalian</label>
                            <div class="input-group">
                                <span class="input-group-text fw-bold">Rp</span>
                                <div class="form-control" id="changeDisplay">0</div>
                            </div>
                        </div>

                        <button type="submit" id="submitBtn" class="btn btn-success w-100 fw-bold py-2" disabled>
                            <i class="bi bi-check-circle me-2"></i>Proses Transaksi
                        </button>
                        <button type="button" class="btn btn-outline-danger w-100 mt-2 btn-sm" onclick="clearCart()">
                            <i class="bi bi-trash me-1"></i>Kosongkan Keranjang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Floating Cart Button (mobile) --}}
<button id="floatingCart" class="btn btn-success" onclick="scrollToCart()">
    <i class="bi bi-cart3 me-2"></i>
    <span id="floatLabel">0 item</span>
    <span class="ms-2 ps-2 border-start border-white border-opacity-50" id="floatTotal">Rp 0</span>
</button>

{{-- ===== MODAL Input Qty ===== --}}
<div class="modal fade" id="qtyModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header py-2">
                <div>
                    <div class="fw-bold" id="modalProductName" style="font-size:0.95rem;"></div>
                    <div class="text-success small fw-semibold" id="modalProductPrice"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pb-2">
                <img id="modalProductImg" src="" alt=""
                    class="rounded mb-3 d-block mx-auto" style="width:90px;height:90px;object-fit:cover;">
                <label class="form-label fw-semibold small mb-1">Jumlah</label>
                <div class="input-group">
                    <button class="btn btn-outline-secondary" type="button" onclick="modalQtyChange(-1)">−</button>
                    <input type="number" id="modalQtyInput" class="form-control text-center fw-bold fs-5"
                        min="1" value="1">
                    <button class="btn btn-outline-secondary" type="button" onclick="modalQtyChange(1)">+</button>
                </div>
                <div class="text-muted small mt-1 text-center" id="modalStockInfo"></div>
            </div>
            <div class="modal-footer py-2 gap-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success flex-grow-1 fw-semibold" onclick="confirmQty()">
                    <i class="bi bi-cart-plus me-1"></i>Masukkan ke Keranjang
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ───── Data Produk dari Server ─────
const PRODUCTS = {
    @foreach($products as $p)
    {{ $p->id }}: {
        id: {{ $p->id }},
        name: @json($p->name),
        price: {{ $p->selling_price }},
        stock: {{ $p->stock }},
        unit: @json($p->unit),
        img: @json($p->image_url),
    },
    @endforeach
};

// ───── State ─────
const cart = {};
let modalProductId = null;
const qtyModal = new bootstrap.Modal(document.getElementById('qtyModal'));

// ───── Format Rupiah ─────
function fmt(n) {
    return 'Rp ' + Math.floor(n).toLocaleString('id-ID');
}
function fmtInput(n) {
    return Math.floor(n).toLocaleString('id-ID');
}
function parseRupiah(str) {
    return parseInt(str.replace(/\./g, '').replace(/[^0-9]/g, '')) || 0;
}

// ───── Klik Produk → Buka Modal ─────
function onProductClick(id, outOfStock) {
    if (outOfStock) return;
    const p = PRODUCTS[id];
    modalProductId = id;
    document.getElementById('modalProductName').textContent = p.name;
    document.getElementById('modalProductPrice').textContent = fmt(p.price) + ' / ' + p.unit;
    document.getElementById('modalProductImg').src = p.img;
    document.getElementById('modalStockInfo').textContent = 'Stok tersedia: ' + p.stock + ' ' + p.unit;

    const currentQty = cart[id] ? cart[id].qty : 1;
    document.getElementById('modalQtyInput').value = currentQty;
    document.getElementById('modalQtyInput').max = p.stock;
    qtyModal.show();
    setTimeout(() => document.getElementById('modalQtyInput').select(), 300);
}

function modalQtyChange(delta) {
    const input = document.getElementById('modalQtyInput');
    const p = PRODUCTS[modalProductId];
    let val = parseInt(input.value) + delta;
    val = Math.max(1, Math.min(val, p.stock));
    input.value = val;
}

function confirmQty() {
    const qty = parseInt(document.getElementById('modalQtyInput').value) || 1;
    const p = PRODUCTS[modalProductId];
    cart[modalProductId] = { qty: Math.min(qty, p.stock) };
    qtyModal.hide();
    renderCart();
}

// ───── Render Keranjang ─────
function renderCart() {
    const body = document.getElementById('cartBody');
    const hidden = document.getElementById('hiddenItems');
    body.innerHTML = '';
    hidden.innerHTML = '';
    let total = 0;
    let totalItems = 0;
    let idx = 0;

    for (const id in cart) {
        const p = PRODUCTS[id];
        const qty = cart[id].qty;
        const sub = p.price * qty;
        total += sub;
        totalItems += qty;

        body.innerHTML += `
        <tr class="cart-item-row">
            <td>
                <img src="${p.img}" style="width:32px;height:32px;object-fit:cover;border-radius:6px;" class="me-1">
                <span style="font-size:0.8rem;">${p.name}</span>
            </td>
            <td>
                <div class="qty-box">
                    <button class="btn btn-outline-secondary qty-btn" onclick="changeQty(${id},-1)">−</button>
                    <input type="number" class="form-control qty-box" value="${qty}" min="1" max="${p.stock}"
                        onchange="setQty(${id}, this.value)" style="width:48px;text-align:center;padding:2px 4px;font-size:0.85rem;">
                    <button class="btn btn-outline-secondary qty-btn" onclick="changeQty(${id},1)">+</button>
                </div>
            </td>
            <td style="white-space:nowrap;">${fmt(sub)}</td>
            <td><button class="btn btn-sm btn-link text-danger p-0" onclick="removeItem(${id})"><i class="bi bi-x-lg"></i></button></td>
        </tr>`;

        hidden.innerHTML += `
            <input type="hidden" name="items[${idx}][product_id]" value="${id}">
            <input type="hidden" name="items[${idx}][quantity]" value="${qty}">`;
        idx++;

        // update badge di kartu
        const badge = document.getElementById('badge-' + id);
        const card  = badge?.closest('.product-card');
        if (badge) badge.textContent = qty;
        if (card)  card.classList.add('in-cart');
    }

    const isEmpty = Object.keys(cart).length === 0;
    document.getElementById('cartEmpty').style.display  = isEmpty ? '' : 'none';
    document.getElementById('cartFilled').style.display = isEmpty ? 'none' : '';
    document.getElementById('cartFooter').style.display = isEmpty ? 'none' : '';
    document.getElementById('totalDisplay').textContent = fmt(total);
    document.getElementById('totalItemsBadge').textContent = totalItems + ' item';

    buildQuickPay(total);
    updateChange(total);
    updateFloatingCart(totalItems, total);
}

function changeQty(id, delta) {
    if (!cart[id]) return;
    const p = PRODUCTS[id];
    cart[id].qty = Math.max(1, Math.min(cart[id].qty + delta, p.stock));
    renderCart();
}

function setQty(id, val) {
    const p = PRODUCTS[id];
    const qty = Math.max(1, Math.min(parseInt(val) || 1, p.stock));
    cart[id].qty = qty;
    renderCart();
}

function removeItem(id) {
    delete cart[id];
    const badge = document.getElementById('badge-' + id);
    const card  = badge?.closest('.product-card');
    if (badge) badge.textContent = '0';
    if (card)  card.classList.remove('in-cart');
    renderCart();
}

function clearCart() {
    for (const id in cart) {
        const badge = document.getElementById('badge-' + id);
        const card  = badge?.closest('.product-card');
        if (badge) badge.textContent = '0';
        if (card)  card.classList.remove('in-cart');
    }
    for (const k in cart) delete cart[k];
    renderCart();
}

// ───── Tombol Cepat Bayar ─────
function buildQuickPay(total) {
    const container = document.getElementById('quickPayBtns');
    container.innerHTML = '';
    if (total === 0) return;
    const suggestions = [total, ...generateRoundUps(total)];
    const seen = new Set();
    suggestions.forEach(v => {
        if (seen.has(v)) return;
        seen.add(v);
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-outline-primary btn-sm';
        btn.style.fontSize = '0.78rem';
        btn.textContent = fmt(v);
        btn.onclick = () => setPayment(v);
        container.appendChild(btn);
    });
}

function generateRoundUps(total) {
    const rounds = [];
    const units = [1000, 2000, 5000, 10000, 20000, 50000, 100000];
    for (const u of units) {
        const r = Math.ceil(total / u) * u;
        if (r >= total && r <= total * 2) rounds.push(r);
        if (rounds.length >= 4) break;
    }
    return [...new Set(rounds)].sort((a, b) => a - b).slice(0, 4);
}

function setPayment(val) {
    document.getElementById('payDisplay').value = fmtInput(val);
    document.getElementById('paymentInput').value = val;
    const total = getTotal();
    updateChange(total);
}

// ───── Format Input Bayar (Rupiah) ─────
document.getElementById('payDisplay').addEventListener('input', function () {
    const raw = parseRupiah(this.value);
    this.value = raw > 0 ? fmtInput(raw) : '';
    document.getElementById('paymentInput').value = raw;
    updateChange(getTotal());
});

// ───── Hitung Kembalian ─────
function getTotal() {
    let t = 0;
    for (const id in cart) t += PRODUCTS[id].price * cart[id].qty;
    return t;
}

function updateChange(total) {
    const pay = parseInt(document.getElementById('paymentInput').value) || 0;
    const change = pay - total;
    const el = document.getElementById('changeDisplay');

    if (change < 0) {
        el.textContent = '−' + fmtInput(Math.abs(change));
        el.className = 'form-control change-kurang';
    } else {
        el.textContent = fmtInput(change);
        el.className = 'form-control';
    }

    const hasItems = Object.keys(cart).length > 0;
    document.getElementById('submitBtn').disabled = !hasItems || pay < total;
}

// ───── Filter Tab Kategori ─────
document.querySelectorAll('.cat-tab').forEach(tab => {
    tab.addEventListener('click', function () {
        document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        filterProducts();
    });
});

// ───── Search ─────
document.getElementById('searchProduct').addEventListener('input', filterProducts);

function clearSearch() {
    document.getElementById('searchProduct').value = '';
    filterProducts();
    document.getElementById('searchProduct').focus();
}

function filterProducts() {
    const q   = document.getElementById('searchProduct').value.toLowerCase().trim();
    const cat = document.querySelector('.cat-tab.active').dataset.cat;
    let visible = 0;

    document.querySelectorAll('.product-wrapper').forEach(el => {
        const matchSearch = !q || el.dataset.name.includes(q);
        const matchCat    = cat === 'semua' || el.dataset.cat === cat;
        const show = matchSearch && matchCat;
        el.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('noResult').style.display = visible === 0 ? '' : 'none';
}

// ───── Modal qty → Enter ─────
document.getElementById('modalQtyInput').addEventListener('keydown', function (e) {
    if (e.key === 'Enter') { e.preventDefault(); confirmQty(); }
});

// ───── Floating Cart Button (mobile) ─────
function updateFloatingCart(totalItems, total) {
    const btn = document.getElementById('floatingCart');
    const isMobile = window.innerWidth < 992;
    if (isMobile && totalItems > 0) {
        btn.style.display = 'block';
        document.getElementById('floatLabel').textContent = totalItems + ' item';
        document.getElementById('floatTotal').textContent = fmt(total);
    } else {
        btn.style.display = 'none';
    }
}
function scrollToCart() {
    document.getElementById('cart-anchor').scrollIntoView({ behavior: 'smooth', block: 'start' });
}
window.addEventListener('resize', function() {
    let totalItems = 0, total = 0;
    for (const id in cart) { totalItems += cart[id].qty; total += PRODUCTS[id].price * cart[id].qty; }
    updateFloatingCart(totalItems, total);
});
</script>
@endpush
