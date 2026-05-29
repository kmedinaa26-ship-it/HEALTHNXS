@extends('layouts.medico')
@section('title', 'Farmacia') @section('role_title', 'Farmacia Central')
@section('sidebar_nav')
    <a href="/farmacia/dashboard" class="hx-nav-item active"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="/farmacia/catalogo" class="hx-nav-item"><i class="fas fa-pills"></i> Catálogo</a>
    <a href="/farmacia/entradas" class="hx-nav-item"><i class="fas fa-truck-loading"></i> Entradas</a>
    <a href="/farmacia/surtir" class="hx-nav-item"><i class="fas fa-file-prescription"></i> Surtir Recetas</a>
    <a href="/farmacia/kardex" class="hx-nav-item"><i class="fas fa-history"></i> Kardex</a>
    <a href="/farmacia/proveedores" class="hx-nav-item"><i class="fas fa-building"></i> Proveedores</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Farmacia Central <span class="hx-badge hx-badge-orange">Análisis & Stock</span></h1>

<div class="hx-grid-3" style="margin-bottom:2rem;">
    <div class="hx-stat-card hx-stat-card-brand"><div class="hx-stat-label">Total Medicamentos</div><div class="hx-stat-value">{{ $total }}</div></div>
    <div class="hx-stat-card hx-stat-card-orange"><div class="hx-stat-label">Recetas por Surtir</div><div class="hx-stat-value">{{ $pendingPrescriptions }}</div></div>
    <div class="hx-stat-card"><div class="hx-stat-label">Despachos Hoy</div><div class="hx-stat-value">{{ $dispensedToday }}</div></div>
</div>

<div class="hx-grid-2" style="margin-bottom:2rem;">
    <!-- Gráfica de Pastel: Niveles de Stock -->
    <div class="hx-card" style="display:flex; align-items:center; justify-content:space-around;">
        <div>
            <h3 style="font-weight:800; margin-bottom:0.5rem;">Estado de Stock</h3>
            <p style="font-size:0.8rem; color:var(--hx-text-muted)">Análisis Descriptivo</p>
            <div style="margin-top:1rem;">
                <span class="hx-badge hx-badge-success">Óptimo: {{ $okStock }}</span><br><br>
                <span class="hx-badge hx-badge-red">Bajo Stock: {{ $lowStock }}</span>
            </div>
        </div>
        <div style="width: 140px; height: 140px; border-radius: 50%; background: conic-gradient(var(--hx-danger) 0% {{ $lowStock > 0 ? ($lowStock/$total)*100 : 0 }}%, var(--hx-success) {{ $lowStock > 0 ? ($lowStock/$total)*100 : 0 }}% 100%); display:flex; align-items:center; justify-content:center; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <div style="width: 90px; height: 90px; background:white; border-radius:50%; text-align:center; display:flex; flex-direction:column; justify-content:center;">
                <span style="font-size:0.7rem; color:var(--hx-text-muted);">Alerta</span>
                <span style="font-weight:800; font-size:1.5rem; color:var(--hx-brand);">{{ $lowStock }}</span>
            </div>
        </div>
    </div>

    <!-- Gráfica de Pastel: Caducidades -->
    <div class="hx-card" style="display:flex; align-items:center; justify-content:space-around;">
        <div>
            <h3 style="font-weight:800; margin-bottom:0.5rem;">Control de Caducidades</h3>
            <p style="font-size:0.8rem; color:var(--hx-text-muted)">Análisis Predictivo</p>
            <div style="margin-top:1rem;">
                <span class="hx-badge hx-badge-success">Vigentes: {{ $okExpiry }}</span><br><br>
                <span class="hx-badge hx-badge-red">Caducados: {{ $expired }}</span>
            </div>
        </div>
        <div style="width: 140px; height: 140px; border-radius: 50%; background: conic-gradient(var(--hx-danger) 0% {{ $expired > 0 ? ($expired/$total)*100 : 0 }}%, var(--hx-accent) {{ $expired > 0 ? ($expired/$total)*100 : 0 }}% 100%); display:flex; align-items:center; justify-content:center; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <div style="width: 90px; height: 90px; background:white; border-radius:50%; text-align:center; display:flex; flex-direction:column; justify-content:center;">
                <span style="font-size:0.7rem; color:var(--hx-text-muted);">Retirar</span>
                <span style="font-weight:800; font-size:1.5rem; color:var(--hx-accent);">{{ $expired }}</span>
            </div>
        </div>
    </div>
</div>

<!-- MÓDULO BIG DATA / CRISP-DM (Integración Temario) -->
<div class="hx-card" style="border:2px solid var(--hx-accent);">
    <div class="hx-card-header" style="border-bottom:2px solid var(--hx-orange-50);">
        <div class="hx-card-title"><i class="fas fa-database" style="color:var(--hx-accent)"></i> Pipeline Big Data & CRISP-DM (Módulo Proyecto)</div>
    </div>
    <p style="font-size:0.85rem; color:var(--hx-text-secondary); margin-bottom:1rem;">Arquitectura de procesamiento de datos para predicción de inventario y fraude farmacéutico.</p>
    
    <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:1rem; text-align:center; font-size:0.8rem;">
        <div style="background:var(--hx-red-50); padding:1rem; border-radius:12px; border:1px solid var(--hx-red-200)">
            <i class="fas fa-upload" style="font-size:1.5rem; color:var(--hx-brand); margin-bottom:0.5rem;"></i><br>
            <strong>1. Ingesta (ETL)</strong><br>
            <span style="color:var(--hx-text-muted)">CSV, APIs, IoT</span>
        </div>
        <div style="background:var(--hx-orange-50); padding:1rem; border-radius:12px; border:1px solid var(--hx-orange-200)">
            <i class="fas fa-broom" style="font-size:1.5rem; color:var(--hx-accent); margin-bottom:0.5rem;"></i><br>
            <strong>2. Limpieza</strong><br>
            <span style="color:var(--hx-text-muted)">Pandas, Nulos, Estandarización</span>
        </div>
        <div style="background:var(--hx-info-bg); padding:1rem; border-radius:12px; border:1px solid var(--hx-info)">
            <i class="fas fa-brain" style="font-size:1.5rem; color:var(--hx-info); margin-bottom:0.5rem;"></i><br>
            <strong>3. ML Model</strong><br>
            <span style="color:var(--hx-text-muted)">Scikit-Learn, Spark MLlib</span>
        </div>
        <div style="background:var(--hx-success-bg); padding:1rem; border-radius:12px; border:1px solid var(--hx-success)">
            <i class="fas fa-chart-pie" style="font-size:1.5rem; color:var(--hx-success); margin-bottom:0.5rem;"></i><br>
            <strong>4. Visualización</strong><br>
            <span style="color:var(--hx-text-muted)">Power BI, Streamlit</span>
        </div>
    </div>
</div>
@endsection
