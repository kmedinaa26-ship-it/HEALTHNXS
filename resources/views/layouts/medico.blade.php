<!DOCTYPE html>
<html lang="es" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HEALTHNXS | @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
          --hx-red-50: #FFF1F0; --hx-red-100: #FFD6D3; --hx-red-200: #FFB0AA; --hx-red-400: #F05A4E; --hx-red-600: #C7291C; --hx-red-800: #8C1A11;
          --hx-orange-50: #FFF5EC; --hx-orange-100: #FFE0BF; --hx-orange-200: #FFC180; --hx-orange-400: #F57C28; --hx-orange-600: #C05410; --hx-orange-800: #7A3408;
          --hx-amber-50: #FFFBF0; --hx-amber-100: #FFEDB5; --hx-amber-800: #7A5008;
          --hx-warm-50: #FAFAF8; --hx-warm-100: #F5F3EF; --hx-warm-200: #EDE9E1; --hx-warm-300: #D9D2C7; --hx-warm-600: #736860; --hx-warm-800: #3D3530; --hx-warm-900: #1E1A17;
          --hx-success: #2D9E6A; --hx-success-bg: #EBF9F2; --hx-warning: #C08010; --hx-warning-bg: #FFFBF0; --hx-danger: #C7291C; --hx-danger-bg: #FFF1F0; --hx-info: #185FA5; --hx-info-bg: #E6F1FB;
          --hx-bg-page: #F9F7F4; --hx-bg-surface: #FFFFFF;
          --hx-border: rgba(180, 120, 80, 0.18); --hx-border-medium: rgba(180, 120, 80, 0.30);
          --hx-text-primary: #1E1A17; --hx-text-secondary: #736860; --hx-text-muted: #A89F96;
          --hx-brand: #F05A4E; --hx-accent: #F57C28;
          --hx-font: 'Nunito', sans-serif; --hx-radius-lg: 16px; --hx-radius-md: 10px; --hx-radius-full: 9999px;
          --hx-transition: 0.18s ease;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: var(--hx-font); background: var(--hx-bg-page); color: var(--hx-text-primary); font-size: 15px; display: flex; height: 100vh; overflow: hidden; }
        .hx-layout { display: flex; width: 100%; }
        .hx-main { flex: 1; overflow-y: auto; padding: 2rem; background: var(--hx-bg-page); scroll-behavior: smooth; }
        .hx-sidebar { width: 260px; background: var(--hx-bg-surface); border-right: 1px solid var(--hx-border); display: flex; flex-direction: column; padding: 1.5rem 1rem; position: sticky; top:0; height: 100vh; overflow-y: auto; }
        .hx-logo { font-size: 1.25rem; font-weight: 800; padding: 0.25rem 0.75rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem; }
        .hx-logo-accent { color: var(--hx-brand); }
        .hx-nav-item { display: flex; align-items: center; gap: 0.625rem; padding: 0.55rem 0.875rem; border-radius: var(--hx-radius-md); font-size: 0.9rem; font-weight: 500; color: var(--hx-text-secondary); text-decoration: none; transition: all var(--hx-transition); }
        .hx-nav-item:hover { background: var(--hx-orange-50); color: var(--hx-orange-600); }
        .hx-nav-item.active { background: var(--hx-red-50); color: var(--hx-brand); font-weight: 700; border-left: 3px solid var(--hx-brand); }
        .hx-sidebar-footer { margin-top: auto; padding-top: 1rem; border-top: 1px solid var(--hx-border); }
        .hx-card { background: var(--hx-bg-surface); border: 1px solid var(--hx-border); border-radius: var(--hx-radius-lg); padding: 1.5rem; margin-bottom: 1.5rem; }
        .hx-card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--hx-border); }
        .hx-card-title { font-size: 1rem; font-weight: 700; }
        .hx-stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .hx-stat-card { background: var(--hx-bg-surface); border: 1px solid var(--hx-border); border-radius: var(--hx-radius-lg); padding: 1.25rem; }
        .hx-stat-label { font-size: 0.78rem; font-weight: 700; color: var(--hx-text-muted); text-transform: uppercase; margin-bottom: 0.4rem; }
        .hx-stat-value { font-size: 2rem; font-weight: 800; line-height: 1.1; }
        .hx-stat-card-brand { background: var(--hx-red-50); border-color: var(--hx-red-200); } .hx-stat-card-brand .hx-stat-value { color: var(--hx-brand); }
        .hx-stat-card-orange { background: var(--hx-orange-50); border-color: var(--hx-orange-200); } .hx-stat-card-orange .hx-stat-value { color: var(--hx-accent); }
        .hx-btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem; padding: 0.55rem 1.25rem; border-radius: var(--hx-radius-md); font-family: var(--hx-font); font-size: 0.875rem; font-weight: 700; cursor: pointer; border: none; transition: all var(--hx-transition); text-decoration: none; }
        .hx-btn-primary { background: var(--hx-brand); color: white; } .hx-btn-primary:hover { background: #D94439; }
        .hx-btn-accent { background: var(--hx-accent); color: white; } .hx-btn-accent:hover { background: #DE6618; }
        .hx-btn-danger { background: var(--hx-danger-bg); color: var(--hx-danger); border: 1px solid var(--hx-red-200); }
        .hx-btn-sm { padding: 0.35rem 0.875rem; font-size: 0.8rem; }
        .hx-badge { display: inline-flex; padding: 3px 10px; border-radius: var(--hx-radius-full); font-size: 0.75rem; font-weight: 700; }
        .hx-badge-red { background: var(--hx-red-100); color: var(--hx-red-800); }
        .hx-badge-success { background: var(--hx-success-bg); color: var(--hx-success); }
        .hx-badge-orange { background: var(--hx-orange-100); color: var(--hx-orange-800); }
        .hx-badge-info { background: var(--hx-info-bg); color: var(--hx-info); }
        .hx-form-group { display: flex; flex-direction: column; gap: 0.375rem; margin-bottom: 1rem; }
        .hx-label { font-size: 0.82rem; font-weight: 700; color: var(--hx-text-secondary); text-transform: uppercase; }
        .hx-input, .hx-select, .hx-textarea { background: var(--hx-warm-50); border: 1.5px solid var(--hx-border-medium); border-radius: var(--hx-radius-md); padding: 0.6rem 0.875rem; font-family: var(--hx-font); font-size: 0.9rem; color: var(--hx-text-primary); outline: none; width: 100%; }
        .hx-input:focus, .hx-select:focus { border-color: var(--hx-brand); box-shadow: 0 0 0 3px rgba(240, 90, 78, 0.14); }
        .hx-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .hx-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .hx-alert { padding: 0.875rem 1rem; border-radius: var(--hx-radius-md); font-size: 0.875rem; margin-bottom: 1rem; border-left: 3px solid; }
        .hx-alert-success { background: var(--hx-success-bg); border-color: var(--hx-success); color: var(--hx-success); }
        .hx-alert-danger { background: var(--hx-danger-bg); border-color: var(--hx-danger); color: var(--hx-red-800); }
        .hx-table-wrapper { border: 1px solid var(--hx-border); border-radius: var(--hx-radius-lg); overflow: hidden; background: var(--hx-bg-surface); }
        .hx-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        .hx-table thead { background: var(--hx-orange-50); }
        .hx-table th { padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.07em; color: var(--hx-orange-800); }
        .hx-table td { padding: 0.75rem 1rem; border-bottom: 1px solid var(--hx-border); }
        .hx-table tbody tr:last-child td { border-bottom: none; }
        .hx-table tbody tr:hover { background: var(--hx-orange-50); }
        .bed-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 0.75rem; }
        .bed-card { padding: 0.75rem; border-radius: 8px; text-align: center; font-size: 0.8rem; font-weight: 700; border: 1px solid; }
        .bed-free { background: var(--hx-success-bg); color: var(--hx-success); border-color: #6EE7B7; }
        .bed-occupied { background: var(--hx-danger-bg); color: var(--hx-red-800); border-color: #FCA5A5; }
        .pharma-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .pharma-card { border: 1px solid var(--hx-border); border-radius: var(--hx-radius-lg); padding: 1.5rem; text-align: center; cursor: pointer; transition: all 0.2s; text-decoration: none; color: var(--hx-text-primary); display: block; }
        .pharma-card:hover { border-color: var(--hx-accent); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .pharma-card i { font-size: 2rem; color: var(--hx-accent); margin-bottom: 0.75rem; display: block; }
        .pharma-card h4 { font-size: 0.9rem; font-weight: 700; }
    </style>
</head>
<body>
    <div class="hx-layout">
        <div class="hx-sidebar">
            <div class="hx-logo"><i class="fas fa-heartbeat hx-logo-accent"></i> HEALTH<span class="hx-logo-accent">NXS</span></div>
            <div style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: var(--hx-text-muted); padding: 0.75rem 0.875rem 0.25rem;">@yield('role_title')</div>
            @yield('sidebar_nav')
            <div class="hx-sidebar-footer">
                <form action="/logout" method="POST" style="display:flex;">@csrf <button type="submit" class="hx-nav-item" style="color: var(--hx-danger); width:100%; border:none; background:none; cursor:pointer; font-size:0.9rem;"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</button></form>
            </div>
        </div>
        <main class="hx-main" id="main-content">
            @if(session('success'))<div class="hx-alert hx-alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
            @if($errors->any())<div class="hx-alert hx-alert-danger"><i class="fas fa-exclamation-triangle"></i> {{ $errors->first() }}</div>@endif
            @yield('content')
        </main>
    </div>
</body>
</html>
