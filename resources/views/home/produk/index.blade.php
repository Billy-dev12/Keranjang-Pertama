<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Produk</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height:100vh; padding:2rem; }
        .main-container { max-width:1400px; margin:0 auto; background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); border-radius:24px; padding:2.5rem; box-shadow:0 20px 60px rgba(0,0,0,0.1); }
        .header { text-align:center; margin-bottom:3rem; }
        .header h1 { font-size:3rem; font-weight:700; background: linear-gradient(135deg, #667eea, #764ba2); -webkit-background-clip:text; -webkit-text-fill-color:transparent; margin-bottom:0.5rem; }
        .header p { color:#64748b; font-size:1.1rem; }
        .action-bar { display:flex; justify-content:space-between; align-items:center; margin-bottom:3rem; padding:1.5rem; background: rgba(255,255,255,0.7); border-radius:16px; border:1px solid rgba(255,255,255,0.2); }
        .action-left, .action-right { display:flex; gap:1rem; align-items:center; }
        .btn { padding:12px 24px; text-decoration:none; border-radius:12px; color:white; display:inline-flex; align-items:center; gap:0.5rem; border:none; cursor:pointer; font-weight:600; font-size:0.95rem; transition:all 0.3s cubic-bezier(0.4,0,0.2,1); position:relative; overflow:hidden; }
        .btn::before { content:''; position:absolute; top:0; left:-100%; width:100%; height:100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); transition:left 0.5s; }
        .btn:hover::before { left:100%; }
        .btn:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(0,0,0,0.15); }
        .btn-add-product { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        .btn-view-cart { background: linear-gradient(135deg, #10b981, #059669); }
        .btn-edit { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .btn-delete { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .btn-riwayat { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .btn-add-cart { background: linear-gradient(135deg, #10b981, #059669); flex:1; }
        .cart-badge { background: linear-gradient(135deg, #ef4444, #dc2626); color:white; border-radius:20px; padding:4px 12px; font-size:0.8rem; font-weight:bold; margin-left:8px; animation:pulse 2s infinite; }
        @keyframes pulse { 0%,100%{ transform:scale(1); } 50%{ transform:scale(1.1); } }
        .success-message { background: linear-gradient(135deg, #dcfce7, #bbf7d0); color:#166534; border:2px solid #22c55e; padding:1rem 1.5rem; border-radius:12px; margin-bottom:2rem; text-align:center; font-weight:600; animation:slideIn 0.5s ease-out; }
        @keyframes slideIn { from{ opacity:0; transform:translateY(-20px); } to{ opacity:1; transform:translateY(0); } }
        .product-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(350px,1fr)); gap:2rem; margin-top:1rem; }
        .product-card { background: linear-gradient(135deg,#ffffff,#f8fafc); border-radius:20px; padding:2rem; border:2px solid rgba(255,255,255,0.3); transition: all 0.4s cubic-bezier(0.4,0,0.2,1); position:relative; overflow:hidden; }
        .product-card::before { content:''; position:absolute; top:0; left:0; right:0; height:4px; background: linear-gradient(135deg, #667eea, #764ba2); }
        .product-card:hover { transform:translateY(-8px) scale(1.02); box-shadow:0 25px 50px rgba(102,126,234,0.25); border-color: rgba(102,126,234,0.3); }
        .product-info { margin-bottom:2rem; }
        .product-name { font-size:1.5rem; font-weight:700; color:#1e293b; margin-bottom:1rem; line-height:1.3; }
        .product-details { display:flex; flex-direction:column; gap:0.75rem; }
        .product-price { font-size:1.5rem; font-weight:800; background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .product-stock { display:flex; align-items:center; gap:0.5rem; color:#64748b; font-weight:500; }
        .stock-indicator { width:8px; height:8px; border-radius:50%; background:#10b981; }
        .stock-indicator.low { background:#f59e0b; }
        .stock-indicator.out { background:#ef4444; }
        .product-actions { display:flex; flex-direction:column; gap:1rem; }
        .action-row { display:flex; gap:0.75rem; }
        .btn-small { padding:10px 16px; font-size:0.9rem; border-radius:10px; }
        .no-products { text-align:center; padding:4rem 2rem; color:#64748b; font-size:1.2rem; font-style:italic; }
        .empty-icon { font-size:4rem; margin-bottom:1rem; opacity:0.5; }
        @media (max-width:768px){ .product-grid{ grid-template-columns:1fr; gap:1.5rem; } .action-bar{ flex-direction:column; gap:1rem; align-items:stretch; } .action-left,.action-right{ flex-direction:column; width:100%; } .action-row{ flex-direction:column; } }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header">
            <h1>🛍️ Daftar Produk</h1>
            <p>Kelola dan jelajahi koleksi produk Anda</p>
        </div>

        <!-- Pesan sukses -->
        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="action-bar">
            <div class="action-left">
                <a href="{{ route('produk.create') }}" class="btn btn-add-product">➕ Tambah Produk Baru</a>
            </div>
            <div class="action-right">
                <a href="{{ route('cart.index') }}" class="btn btn-view-cart">
                    🛒 Lihat Keranjang
                    <span class="cart-badge">{{ count(session('cart', [])) }}</span>
                </a>
                <a href="{{ route('transaksi.index') }}" class="btn btn-riwayat">
                    📋 Riwayat Transaksi
                </a>
            </div>
        </div>

        <div class="product-grid">
            @forelse($produk as $product)
                <div class="product-card">
                    <div class="product-info">
                        <h3 class="product-name">{{ $product->nama_produk }}</h3>
                        <div class="product-details">
                            <p class="product-price">Rp. {{ number_format($product->harga,0,',','.') }}</p>
                            <div class="product-stock">
                                <span class="stock-indicator @if($product->stok==0) out @elseif($product->stok<5) low @endif"></span>
                                <span>Stok: {{ $product->stok }} unit</span>
                            </div>
                        </div>
                    </div>
                    <div class="product-actions">
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-add-cart" @if($product->stok==0) disabled style="opacity:0.5;cursor:not-allowed;" @endif>
                                @if($product->stok==0) ❌ Stok Habis @else 🛒 Tambah ke Keranjang @endif
                            </button>
                        </form>
                        <div class="action-row">
                            <a href="{{ route('produk.edit', $product->id) }}" class="btn btn-edit btn-small">✏️ Edit</a>
                            <form action="{{ route('produk.destroy', $product->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-delete btn-small" onclick="return confirm('Yakin hapus produk ini?')">🗑️ Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="no-products">
                    <div class="empty-icon">📦</div>
                    <p>Belum ada produk yang tersedia</p>
                    <p>Tambahkan produk pertama Anda!</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
