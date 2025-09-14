<!-- resources/views/layouts/main.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter', sans-serif; background: linear-gradient(135deg,#667eea,#764ba2); min-height:100vh; padding:2rem; }
        .main-container {
            max-width:1200px; margin:0 auto; background: rgba(255,255,255,0.95); padding:2.5rem; border-radius:24px;
            box-shadow:0 20px 60px rgba(0,0,0,0.1);
        }
        h1 { font-size:2.5rem; margin-bottom:2rem; background: linear-gradient(135deg,#667eea,#764ba2); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .btn {
            padding:12px 24px; border:none; border-radius:12px; cursor:pointer; font-weight:600; font-size:1rem;
            color:white; display:inline-block; text-decoration:none; transition:all 0.3s; position:relative; overflow:hidden;
        }
        .btn:hover { transform: translateY(-2px); box-shadow:0 8px 25px rgba(0,0,0,0.15); }
        .btn-add { background: linear-gradient(135deg,#3b82f6,#1d4ed8); }
        .btn-view { background: linear-gradient(135deg,#10b981,#059669); }
        .btn-edit { background: linear-gradient(135deg,#f59e0b,#d97706); }
        .btn-delete { background: linear-gradient(135deg,#ef4444,#dc2626); }
        .btn-riwayat { background: linear-gradient(135deg,#8b5cf6,#7c3aed); }
        .success-message { background: linear-gradient(135deg,#dcfce7,#bbf7d0); color:#166534; border:2px solid #22c55e; padding:1rem 1.5rem; border-radius:12px; margin-bottom:2rem; text-align:center; font-weight:600; }
        .form-group { margin-bottom:1.5rem; }
        label { display:block; margin-bottom:0.5rem; font-weight:600; color:#1e293b; }
        input, textarea { width:100%; padding:10px; border-radius:12px; border:1px solid #ccc; font-size:1rem; }
        .error-message { color:#dc2626; background:rgba(254,202,202,0.3); padding:0.5rem 1rem; border-radius:8px; margin-top:0.5rem; }
        .back-link { display:block; text-align:center; margin-top:2rem; color:#64748b; text-decoration:none; }
        .back-link:hover { color:#1e293b; }
        .product-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(350px,1fr)); gap:2rem; margin-top:1rem; }
        .product-card { background: linear-gradient(135deg,#ffffff,#f8fafc); border-radius:20px; padding:2rem; border:2px solid rgba(255,255,255,0.3); transition:all 0.4s; position:relative; overflow:hidden; }
        .product-card:hover { transform: translateY(-8px) scale(1.02); box-shadow:0 25px 50px rgba(102,126,234,0.25); border-color: rgba(102,126,234,0.3); }
        .product-info { margin-bottom:2rem; }
        .product-name { font-size:1.5rem; font-weight:700; color:#1e293b; margin-bottom:1rem; line-height:1.3; }
        .product-details { display:flex; flex-direction:column; gap:0.75rem; }
        .product-price { font-size:1.5rem; font-weight:800; background: linear-gradient(135deg,#10b981,#059669); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .product-stock { display:flex; align-items:center; gap:0.5rem; color:#64748b; font-weight:500; }
        .stock-indicator { width:8px; height:8px; border-radius:50%; background:#10b981; }
        .stock-indicator.low { background:#f59e0b; }
        .stock-indicator.out { background:#ef4444; }
        .product-actions { display:flex; flex-direction:column; gap:1rem; }
        .action-row { display:flex; gap:0.75rem; }
        .btn-small { padding:10px 16px; font-size:0.9rem; border-radius:10px; }
        @media (max-width:768px) { body { padding:1rem; } .main-container { padding:1.5rem; border-radius:16px; } h1 { font-size:2rem; } .product-grid { grid-template-columns:1fr; gap:1.5rem; } }
    </style>

    @stack('head')
</head>
<body>
    <div class="main-container">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
