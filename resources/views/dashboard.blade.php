@extends('layouts.medico')
@section('title', 'Centro de Mando') @section('role_title', 'Super Admin')
@section('sidebar_nav')
    <a href="/dashboard" class="hx-nav-item active"><i data-lucide="layout-dashboard"></i> Inicio</a>
    <a href="/personal" class="hx-nav-item"><i data-lucide="shield-check"></i> Seguridad Personal</a>
    <a href="/ingesta" class="hx-nav-item"><i data-lucide="upload-cloud"></i> Ingesta Datos</a>
@endsection
@section('content')
<h1 class="hx-page-title">Centro de Mando Operativo</h1>

<!-- ÍNDICE DE RIESGO HOSPITALARIO -->
<div class="hx-card" style="border-left: 5px solid {{ $riskIndex >= 80 ? '#059669' : ($riskIndex >= 50 ? '#D97706' : '#DC2626') }}; margin-bottom:2rem;">
    <div style="display:flex; align-items:center; gap:2rem; padding:1rem;">
        <div style="flex:1;">
            <h2 style="font-size:1.2rem; font-weight:700; margin:0;">🛡 Índice de Riesgo Hospitalario</h2>
            <p style="font-size:0.85rem; color:var(--hx-text-muted); margin:0;">Calculado por Veracidad de Datos y Ocupación</p>
        </div>
        <div style="text-align:center; padding:0 2rem;">
            <div style="font-size:3rem; font-weight:900; color:{{ $riskIndex >= 80 ? '#059669' : ($riskIndex >= 50 ? '#D97706' : '#DC2626') }};">{{ $riskIndex }}%</div>
            <span style="font-size:0.8rem; font-weight:600;">Seguridad</span>
        </div>
        <div style="flex:1; text-align:right;">
            @if($riskIndex < 80)
                <span style="color:#DC2626; font-weight:700;">🚨 Requiere Atención</span>
            @else
                <span style="color:#059669; font-weight:700;">✅ Operación Segura</span>
            @endif
        </div>
    </div>
</div>

<!-- ALERTAS DE VERACIDAD -->
@if($highRiskPatients > 0 || $unverifiedDoctors > 0)
<div class="hx-card" style="border-left:4px solid var(--hx-warning); margin-bottom:1.5rem;">
    <div class="hx-card-header"><div class="hx-card-title"><i data-lucide="alert-triangle" style="color:var(--hx-warning)"></i> Alertas de Seguridad</div></div>
    <div style="display:flex; gap:2rem; padding:0.5rem 0;">
        @if($unverifiedDoctors > 0)
            <div style="flex:1; text-align:center; border-right:1px solid var(--hx-border);">
                <h2 style="color:var(--hx-danger); margin:0;">{{ $unverifiedDoctors }}</h2>
                <p style="font-size:0.9rem; font-weight:600;">Médicos sin Cédula</p>
                <a href="/personal" class="hx-btn hx-btn-ghost hx-btn-sm">Validar</a>
            </div>
        @endif
        @if($highRiskPatients > 0)
            <div style="flex:1; text-align:center;">
                <h2 style="color:var(--hx-warning); margin:0;">{{ $highRiskPatients }}</h2>
                <p style="font-size:0.9rem; font-weight:600;">Pacientes Riesgo</p>
                <a href="/pacientes" class="hx-btn hx-btn-ghost hx-btn-sm">Validar</a>
            </div>
        @endif
    </div>
</div>
@endif

<div class="hx-grid-3" style="margin-bottom:2rem;">
    <div class="hx-stat-card brand">
        <div class="hx-stat-label">Ocupación Hospitalaria</div>
        <div class="hx-stat-value">{{ $percentage }}%</div>
        <p style="font-size:0.8rem; opacity:0.8;">{{ $occupiedBeds }} de {{ $totalBeds }} camas</p>
    </div>
    <div class="hx-stat-card orange">
        <div class="hx-stat-label">Ingresos</div>
        <div class="hx-stat-value">${{ number_format($ingresos, 0) }}</div>
    </div>
    <div class="hx-stat-card">
        <div class="hx-stat-label">Personal Activo</div>
        <div class="hx-stat-value">{{ $staffCount }}</div>
    </div>
</div>

<div class="hx-grid-2">
    <!-- ACTIVIDAD EN TIEMPO REAL (MongoDB) -->
    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i data-lucide="activity" style="color:var(--hx-brand)"></i> Actividad en Tiempo Real</div></div>
        <div style="max-height: 300px; overflow-y: auto;">
            @foreach($auditLogs as $log)
            <div style="display:flex; gap:0.75rem; padding:0.75rem 0; border-bottom:1px solid var(--hx-border);">
                <div style="width:8px; height:8px; background:var(--hx-brand); border-radius:50%; margin-top:6px;"></div>
                <div style="flex:1;">
                    <div style="font-size:0.85rem; font-weight:600;">{{ $log['user_name'] ?? 'Sistema' }} - {{ $log['action'] }}</div>
                    <div style="font-size:0.75rem; color:var(--hx-text-muted);">{{ $log['timestamp'] ?? '' }} | IP: {{ $log['ip'] ?? '' }}</div>
                </div>
            </div>
            @endforeach
            @if(empty($auditLogs))
                <p style="color:var(--hx-text-muted); text-align:center; padding:2rem;">Sin actividad reciente registrada en MongoDB.</p>
            @endif
        </div>
    </div>

    <!-- ASEGURADORAS -->
    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i data-lucide="shield" style="color:var(--hx-brand)"></i> Aseguradoras</div></div>
        <div class="hx-table-wrapper">
            <table class="hx-table">
                <thead><tr><th>Nombre</th><th>Estado</th></tr></thead>
                <tbody>
                    @foreach($insurances as $i)
                    <tr>
                        <td><strong>{{ $i->name }}</strong></td>
                        <td>{{ $i->is_active ? '✅ Vigente' : '❌ Sospechosa' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
