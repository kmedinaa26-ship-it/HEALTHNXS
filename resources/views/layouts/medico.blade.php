<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HealthNXS')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root { --hx-bg: #f1f5f9; --hx-bg-card: #ffffff; --hx-bg-sidebar: #ffffff; --hx-brand: #0ea5e9; --hx-brand-light: #38bdf8; --hx-accent: #f59e0b; --hx-danger: #ef4444; --hx-success: #10b981; --hx-warning: #f59e0b; --hx-text: #0f172a; --hx-text-muted: #64748b; --hx-border: #e2e8f0; --hx-danger-bg: rgba(239,68,68,0.08); --hx-success-bg: rgba(16,185,129,0.08); --hx-warning-bg: rgba(245,158,11,0.08); --hx-brand-bg: rgba(14,165,233,0.08); }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:var(--hx-bg); color:var(--hx-text); display:flex; min-height:100vh; }
        .hx-sidebar { width:260px; background:var(--hx-bg-sidebar); border-right:1px solid var(--hx-border); display:flex; flex-direction:column; position:fixed; top:0; left:0; bottom:0; z-index:50; }
        .hx-sidebar-brand { padding:1.25rem 1.5rem; border-bottom:1px solid var(--hx-border); }
        .hx-sidebar-brand h1 { font-size:1.2rem; font-weight:800; background:linear-gradient(135deg,var(--hx-brand),#0284c7); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .hx-sidebar-role { font-size:0.65rem; color:var(--hx-accent); font-weight:700; text-transform:uppercase; letter-spacing:1px; background:var(--hx-warning-bg); padding:2px 8px; border-radius:4px; }
        .hx-sidebar-nav { flex:1; padding:1rem 0; overflow-y:auto; }
        .hx-nav-section { padding:0.5rem 1.5rem; font-size:0.65rem; font-weight:700; color:var(--hx-text-muted); text-transform:uppercase; letter-spacing:1.5px; margin-top:0.5rem; }
        .hx-nav-item { display:flex; align-items:center; gap:0.75rem; padding:0.6rem 1.5rem; color:var(--hx-text-muted); text-decoration:none; font-size:0.85rem; font-weight:500; transition:all 0.2s; border-left:3px solid transparent; }
        .hx-nav-item:hover { background:var(--hx-brand-bg); color:var(--hx-text); }
        .hx-nav-item.active { color:var(--hx-brand); background:var(--hx-brand-bg); border-left-color:var(--hx-brand); font-weight:600; }
        .hx-nav-item i { width:18px; height:18px; }
        .hx-sidebar-footer { padding:1rem 1.5rem; border-top:1px solid var(--hx-border); }
        .hx-main { margin-left:260px; flex:1; min-height:100vh; }
        .hx-topbar { padding:1rem 2rem; border-bottom:1px solid var(--hx-border); display:flex; justify-content:space-between; align-items:center; background:var(--hx-bg-card); }
        .hx-content { padding:2rem; }
        .hx-page-title { font-size:1.5rem; font-weight:800; margin-bottom:0.25rem; }
        .hx-page-subtitle { font-size:0.85rem; color:var(--hx-text-muted); margin-bottom:2rem; }
        .hx-card { background:var(--hx-bg-card); border:1px solid var(--hx-border); border-radius:12px; margin-bottom:1.5rem; box-shadow:0 1px 3px rgba(0,0,0,0.03); }
        .hx-card-header { padding:1rem 1.5rem; border-bottom:1px solid var(--hx-border); display:flex; justify-content:space-between; align-items:center; }
        .hx-card-title { font-size:0.95rem; font-weight:700; display:flex; align-items:center; gap:0.5rem; }
        .hx-card-body { padding:1.5rem; }
        .hx-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; }
        .hx-grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:1.5rem; }
        .hx-grid-4 { display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:1.5rem; }
        .hx-stat-card { background:var(--hx-bg-card); border:1px solid var(--hx-border); border-radius:12px; padding:1.5rem; }
        .hx-stat-label { font-size:0.75rem; font-weight:600; color:var(--hx-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.5rem; }
        .hx-stat-value { font-size:1.8rem; font-weight:800; }
        .hx-stat-card.brand .hx-stat-value { color:var(--hx-brand); }
        .hx-stat-card.danger .hx-stat-value { color:var(--hx-danger); }
        .hx-stat-card.success .hx-stat-value { color:var(--hx-success); }
        .hx-stat-card.orange .hx-stat-value { color:var(--hx-accent); }
        .hx-table-wrapper { overflow-x:auto; }
        .hx-table { width:100%; border-collapse:collapse; }
        .hx-table th { padding:0.75rem 1rem; font-size:0.7rem; font-weight:700; color:var(--hx-text-muted); text-transform:uppercase; text-align:left; border-bottom:1px solid var(--hx-border); background:#f8fafc; }
        .hx-table td { padding:0.75rem 1rem; font-size:0.85rem; border-bottom:1px solid var(--hx-border); }
        .hx-btn { display:inline-flex; align-items:center; gap:0.5rem; padding:0.5rem 1rem; border-radius:8px; font-size:0.8rem; font-weight:600; border:none; cursor:pointer; text-decoration:none; transition:all 0.2s; }
        .hx-btn-brand { background:var(--hx-brand); color:white; }
        .hx-btn-danger { background:var(--hx-danger); color:white; }
        .hx-btn-success { background:var(--hx-success); color:white; }
        .hx-btn-ghost { background:transparent; color:var(--hx-brand); border:1px solid var(--hx-border); }
        .hx-btn-sm { padding:0.35rem 0.75rem; font-size:0.75rem; }
        .hx-badge { display:inline-flex; align-items:center; font-size:0.7rem; font-weight:700; padding:0.2rem 0.6rem; border-radius:6px; }
        .hx-badge-success { background:var(--hx-success-bg); color:var(--hx-success); }
        .hx-badge-danger { background:var(--hx-danger-bg); color:var(--hx-danger); }
        .hx-badge-warning { background:var(--hx-warning-bg); color:var(--hx-warning); }
        .hx-badge-brand { background:var(--hx-brand-bg); color:var(--hx-brand); }
        .hx-alert { padding:0.75rem 1rem; border-radius:8px; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem; font-size:0.85rem; }
        .hx-alert-success { background:var(--hx-success-bg); color:#047857; border:1px solid rgba(16,185,129,0.2); }
        .hx-form-group { margin-bottom:1rem; }
        .hx-label { display:block; font-size:0.8rem; font-weight:600; color:var(--hx-text-muted); margin-bottom:0.35rem; }
        .hx-input { width:100%; padding:0.6rem 0.75rem; background:white; border:1px solid var(--hx-border); border-radius:8px; color:var(--hx-text); font-size:0.85rem; }
        .hx-input:focus { outline:none; border-color:var(--hx-brand); box-shadow:0 0 0 3px var(--hx-brand-bg); }
        .hx-modal-bg { position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); display:flex; align-items:center; justify-content:center; z-index:100; }
        .hx-modal { background:white; border-radius:16px; width:500px; max-height:90vh; overflow-y:auto; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25); }
        .hx-modal-header { padding:1.25rem 1.5rem; border-bottom:1px solid var(--hx-border); display:flex; justify-content:space-between; align-items:center; }
        .hx-modal-body { padding:1.5rem; }
        
        /* MAPA CAMAS */
        .hx-bed-card { border:1px solid var(--hx-border); border-radius:10px; padding:1rem; transition:all 0.2s; cursor:pointer; }
        .hx-bed-card:hover { box-shadow:0 4px 6px -1px rgba(0,0,0,0.1); transform:translateY(-2px); }
        .hx-bed-card.free { border-left:4px solid var(--hx-success); background:var(--hx-success-bg); }
        .hx-bed-card.occupied { border-left:4px solid var(--hx-danger); background:var(--hx-danger-bg); }
        .hx-bed-card.reserved { border-left:4px solid var(--hx-accent); background:var(--hx-warning-bg); }
        .hx-bed-card.maintenance { border-left:4px solid var(--hx-text-muted); background:#f1f5f9; }
    </style>
</head>
<body>
    <aside class="hx-sidebar">
        <div class="hx-sidebar-brand"><div><h1>HEALTH NXS</h1><span class="hx-sidebar-role">@yield('role_title', 'Super Admin')</span></div></div>
        <nav class="hx-sidebar-nav">
            <div class="hx-nav-section">Principal</div>
            <a href="/dashboard" class="hx-nav-item @yield('nav_dashboard')"><i data-lucide="layout-dashboard"></i> Inicio</a>
            
            <div class="hx-nav-section">Hospital</div>
            <a href="/pacientes" class="hx-nav-item @yield('nav_pacientes')"><i data-lucide="users"></i> Pacientes</a>
            <a href="/camas" class="hx-nav-item @yield('nav_camas')"><i data-lucide="bed-double"></i> Mapa de Camas</a>
            
            <div class="hx-nav-section">Seguridad</div>
            <a href="/personal" class="hx-nav-item @yield('nav_personal')"><i data-lucide="shield-check"></i> Validación Personal</a>
            <a href="/auditoria" class="hx-nav-item @yield('nav_auditoria')"><i data-lucide="scroll-text"></i> Auditoría Total</a>
            <a href="/cumplimiento" class="hx-nav-item @yield('nav_cumplimiento')"><i data-lucide="gavel"></i> Cumplimiento NOM</a>
            
            <div class="hx-nav-section">Operaciones</div>
            <a href="/farmacia-control" class="hx-nav-item @yield('nav_farmacia')"><i data-lucide="pill"></i> Control Farmacia</a>
            <a href="/kpis" class="hx-nav-item @yield('nav_kpis')"><i data-lucide="bar-chart-3"></i> KPIs</a>
            <a href="/ingesta" class="hx-nav-item @yield('nav_ingesta')"><i data-lucide="upload-cloud"></i> Ingesta Datos</a>
        </nav>
        <div class="hx-sidebar-footer">
            <form method="POST" action="/logout">@csrf <button type="submit" class="hx-btn hx-btn-ghost" style="width:100%;justify-content:center;"><i data-lucide="log-out"></i> Cerrar Sesión</button></form>
        </div>
    </aside>
    <main class="hx-main">
        <header class="hx-topbar">
            <div style="font-size:0.9rem;font-weight:600;color:var(--hx-text-muted);">@yield('title')</div>
            <div style="display:flex;align-items:center;gap:1rem;"><span style="font-size:0.8rem;color:var(--hx-text-muted);">{{ Auth::user()->name ?? 'Admin' }}</span><div style="width:32px;height:32px;border-radius:50%;background:var(--hx-brand);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem;color:white;">SA</div></div>
        </header>
        <div class="hx-content">@yield('content')</div>
    </main>
    <script>lucide.createIcons();</script>
</body>
</html>
