@extends('layouts.medico')
@section('title', 'Finanzas') @section('role_title', 'Administración')
@section('sidebar_nav')
    <a href="/finanzas/dashboard" class="hx-nav-item active"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="#reportes" class="hx-nav-item"><i class="fas fa-file-alt"></i> Reportes</a>
    <a href="#bigdata" class="hx-nav-item"><i class="fas fa-database"></i> Big Data / IA</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Administración Financiera <span class="hx-badge hx-badge-success">Control Hospitalario</span></h1>

<div class="hx-grid-3" style="margin-bottom:2rem;">
    <div class="hx-stat-card hx-stat-card-brand"><div class="hx-stat-label">Ingresos Totales</div><div class="hx-stat-value" style="color:var(--hx-success)">${{ number_format($ingresos, 0) }}</div></div>
    <div class="hx-stat-card hx-stat-card-orange"><div class="hx-stat-label">Egresos Totales</div><div class="hx-stat-value" style="color:var(--hx-danger)">${{ number_format($egresos, 0) }}</div></div>
    <div class="hx-stat-card"><div class="hx-stat-label">Balance Disponible</div><div class="hx-stat-value">${{ number_format($balance, 0) }}</div></div>
</div>

<div class="hx-grid-2">
    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-plus-circle" style="color:var(--hx-success)"></i> Registrar Movimiento</div></div>
        <form action="/finanzas/movimiento" method="POST">@csrf
            <div class="hx-form-group"><label class="hx-label">Concepto</label><input type="text" name="concept" class="hx-input" required></div>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1rem;">
                <div class="hx-form-group"><label class="hx-label">Tipo</label><select name="type" class="hx-select"><option value="ingreso">Ingreso</option><option value="egreso">Egreso</option></select></div>
                <div class="hx-form-group"><label class="hx-label">Monto</label><input type="number" step="0.01" name="amount" class="hx-input" required></div>
            </div>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1rem;">
                <div class="hx-form-group"><label class="hx-label">Categoría</label><select name="category" class="hx-select"><option value="presupuesto">Presupuesto</option><option value="stock">Stock Farmacia</option><option value="nomina">Nómina</option><option value="servicio">Servicio</option></select></div>
                <div class="hx-form-group"><label class="hx-label">Fecha</label><input type="date" name="date" class="hx-input" required value="{{ now()->format('Y-m-d') }}"></div>
            </div>
            <button type="submit" class="hx-btn hx-btn-primary"><i class="fas fa-save"></i> Guardar</button>
        </form>
    </div>

    <div class="hx-card" id="reportes">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-file-alt" style="color:var(--hx-accent)"></i> Generador de Reportes</div></div>
        <p style="font-size:0.85rem; color:var(--hx-text-muted); margin-bottom:1rem;">Exportación usando Pandas/Python en Backend.</p>
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:0.5rem;">
            <a href="/finanzas/exportar-csv" class="hx-btn hx-btn-accent" style="justify-content:center"><i class="fas fa-file-csv"></i> Financiero CSV</a>
            <button class="hx-btn hx-btn-primary" onclick="alert('JSON API / Pandas: Generando...')"><i class="fas fa-file-code"></i> JSON API</button>
            <button class="hx-btn hx-btn-danger" onclick="alert('PDF / FPDF / ReportLab: Generando...')"><i class="fas fa-file-pdf"></i> Administrativo PDF</button>
            <button class="hx-btn hx-btn-ghost" onclick="alert('Excel / OpenPyXL: Generando...')"><i class="fas fa-file-excel"></i> Médico Excel</button>
        </div>
        <div style="margin-top:1.5rem;">
            <h4 style="font-size:0.85rem; font-weight:700; margin-bottom:0.5rem;">Últimos Movimientos</h4>
            <ul style="list-style:none; font-size:0.85rem;">@foreach($recent as $r)<li style="padding:0.25rem 0; border-bottom:1px solid var(--hx-border)"><i class="fas {{ $r->type == 'ingreso' ? 'fa-arrow-down text-success' : 'fa-arrow-up text-danger' }}"></i> {{ $r->concept }} - <strong>${{ number_format($r->amount, 0) }}</strong></li>@endforeach</ul>
        </div>
    </div>
</div>

<!-- MÓDULO BIG DATA CRISP-DM -->
<div class="hx-card" id="bigdata" style="margin-top:1.5rem; border:2px solid var(--hx-accent);">
    <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-brain" style="color:var(--hx-accent)"></i> Motor de IA & Big Data (CRISP-DM / Python)</div></div>
    <div style="display:grid; grid-template-columns: repeat(6, 1fr); gap:1rem; text-align:center; font-size:0.8rem;">
        <div style="background:var(--hx-red-50); padding:0.75rem; border-radius:8px;"><i class="fas fa-server" style="font-size:1.2rem; color:var(--hx-brand)"></i><br><strong>Ingesta</strong><br><span style="font-size:0.7rem">CSV / APIs</span></div>
        <div style="background:var(--hx-orange-50); padding:0.75rem; border-radius:8px;"><i class="fas fa-broom" style="font-size:1.2rem; color:var(--hx-accent)"></i><br><strong>Limpieza</strong><br><span style="font-size:0.7rem">Pandas Nulos</span></div>
        <div style="background:var(--hx-amber-50); padding:0.75rem; border-radius:8px;"><i class="fas fa-cogs" style="font-size:1.2rem; color:var(--hx-warning)"></i><br><strong>ETL</strong><br><span style="font-size:0.7rem">Mongo / Spark</span></div>
        <div style="background:var(--hx-info-bg); padding:0.75rem; border-radius:8px;"><i class="fas fa-project-diagram" style="font-size:1.2rem; color:var(--hx-info)"></i><br><strong>ML Model</strong><br><span style="font-size:0.7rem">Scikit-Learn</span></div>
        <div style="background:var(--hx-success-bg); padding:0.75rem; border-radius:8px;"><i class="fas fa-chart-pie" style="font-size:1.2rem; color:var(--hx-success)"></i><br><strong>Predicción</strong><br><span style="font-size:0.7rem">Fraudes/Stock</span></div>
        <div style="background:var(--hx-warm-100); padding:0.75rem; border-radius:8px;"><i class="fas fa-eye" style="font-size:1.2rem; color:var(--hx-warm-600)"></i><br><strong>Viz</strong><br><span style="font-size:0.7rem">Streamlit/BI</span></div>
    </div>
</div>
@endsection
