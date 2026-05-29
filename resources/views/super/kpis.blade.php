@extends('layouts.medico')
@section('title', 'KPIs Hospitalarios')
@section('role_title', 'Centro de Analítica')
@section('nav_kpis', 'active')

@section('content')
<h1 class="hx-page-title">Indicadores KPI Hospitalarios</h1>
<p class="hx-page-subtitle">Métricas clave de rendimiento procesadas con Spark y Python.</p>

<!-- KPI PRINCIPALES -->
<div class="hx-grid-4" style="margin-bottom:1.5rem;">
    <div class="hx-stat-card danger">
        <div class="hx-stat-label">Ocupación Hospitalaria</div>
        <div class="hx-stat-value">100%</div>
        <div class="hx-progress" style="margin-top:0.5rem;"><div class="hx-progress-bar" style="width:100%;background:var(--hx-danger);"></div></div>
    </div>
    <div class="hx-stat-card brand">
        <div class="hx-stat-label">Tiempo Espera Prom.</div>
        <div class="hx-stat-value">23 min</div>
        <div class="hx-progress" style="margin-top:0.5rem;"><div class="hx-progress-bar" style="width:46%;background:var(--hx-brand);"></div></div>
    </div>
    <div class="hx-stat-card success">
        <div class="hx-stat-label">Satisfacción</div>
        <div class="hx-stat-value">87%</div>
        <div class="hx-progress" style="margin-top:0.5rem;"><div class="hx-progress-bar" style="width:87%;background:var(--hx-success);"></div></div>
    </div>
    <div class="hx-stat-card orange">
        <div class="hx-stat-label">Mortalidad</div>
        <div class="hx-stat-value">1.2%</div>
        <div class="hx-progress" style="margin-top:0.5rem;"><div class="hx-progress-bar" style="width:1.2%;background:var(--hx-accent);"></div></div>
    </div>
</div>

<div class="hx-grid-2">
    <!-- SCORE DE RIESGO GLOBAL -->
    <div class="hx-card">
        <div class="hx-card-header">
            <div class="hx-card-title"><i data-lucide="brain" style="color:#a855f7;"></i> Score de Riesgo Global</div>
        </div>
        <div class="hx-card-body" style="text-align:center;">
            <div class="hx-risk-gauge danger" style="margin-bottom:1.5rem;">
                <div class="hx-risk-value">38</div>
                <div class="hx-risk-label">Crítico</div>
            </div>
            <div style="display:flex;flex-direction:column;gap:0.75rem;text-align:left;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:0.85rem;">🛡️ Seguridad</span>
                    <span class="hx-badge hx-badge-danger">25%</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:0.85rem;">🛏️ Saturación</span>
                    <span class="hx-badge hx-badge-danger">0%</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:0.85rem;">💊 Farmacia</span>
                    <span class="hx-badge hx-badge-warning">60%</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:0.85rem;">👨‍⚕️ Personal</span>
                    <span class="hx-badge hx-badge-warning">55%</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:0.85rem;">🚑 Urgencias</span>
                    <span class="hx-badge hx-badge-danger">30%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAPA HOSPITALARIO -->
    <div class="hx-card">
        <div class="hx-card-header">
            <div class="hx-card-title"><i data-lucide="map" style="color:var(--hx-brand);"></i> Mapa Hospitalario en Vivo</div>
        </div>
        <div class="hx-card-body">
            <div style="display:flex;gap:1rem;margin-bottom:1rem;flex-wrap:wrap;">
                <span class="hx-badge hx-badge-success">🟢 Libre</span>
                <span class="hx-badge hx-badge-danger">🔴 Ocupada</span>
                <span class="hx-badge hx-badge-warning">🟡 UCI</span>
                <span class="hx-badge" style="background:rgba(168,85,247,0.1);color:#a855f7;">🟣 Quirófano</span>
            </div>
            <div style="margin-bottom:0.75rem;font-size:0.8rem;font-weight:600;color:var(--hx-text-muted);">PISO 1 - Urgencias</div>
            <div class="hx-map-grid" style="margin-bottom:1rem;">
                <div class="hx-map-bed occupied">U-1</div>
                <div class="hx-map-bed occupied">U-2</div>
                <div class="hx-map-bed occupied">U-3</div>
                <div class="hx-map-bed icu">UCI-1</div>
                <div class="hx-map-bed icu">UCI-2</div>
                <div class="hx-map-bed surgery">Q-1</div>
            </div>
            <div style="margin-bottom:0.75rem;font-size:0.8rem;font-weight:600;color:var(--hx-text-muted);">PISO 2 - Hospitalización</div>
            <div class="hx-map-grid">
                <div class="hx-map-bed occupied">H-1</div>
                <div class="hx-map-bed occupied">H-2</div>
                <div class="hx-map-bed occupied">H-3</div>
                <div class="hx-map-bed occupied">H-4</div>
                <div class="hx-map-bed occupied">H-5</div>
                <div class="hx-map-bed free">H-6</div>
            </div>
        </div>
    </div>
</div>

<!-- PRODUCTIVIDAD MÉDICA -->
<div class="hx-card">
    <div class="hx-card-header">
        <div class="hx-card-title"><i data-lucide="trending-up" style="color:var(--hx-success);"></i> Productividad Médica</div>
        <span class="hx-badge hx-badge-brand">Datos: PySpark Analytics</span>
    </div>
    <div class="hx-table-wrapper">
        <table class="hx-table">
            <thead><tr><th>Médico</th><th>Especialidad</th><th>Pacientes/Mes</th><th>Tiempo Prom.</th><th>Satisfacción</th><th>Eficiencia</th></tr></thead>
            <tbody>
                <tr>
                    <td><strong>Dr. House</strong></td><td>Diagnóstico</td><td>45</td><td>18 min</td><td>92%</td>
                    <td><span class="hx-badge hx-badge-success">Alta</span></td>
                </tr>
                <tr>
                    <td><strong>Dr. Strange</strong></td><td>Neurocirugía</td><td>12</td><td>85 min</td><td>88%</td>
                    <td><span class="hx-badge hx-badge-success">Alta</span></td>
                </tr>
                <tr>
                    <td><strong>Dr. Pérez</strong></td><td>General</td><td>68</td><td>12 min</td><td>74%</td>
                    <td><span class="hx-badge hx-badge-warning">Media</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
