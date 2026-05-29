@extends('layouts.medico')
@section('title', 'Auditoría Total')
@section('role_title', 'Centro de Seguridad')
@section('nav_auditoria', 'active')

@section('content')
<h1 class="hx-page-title">Auditoría Total del Sistema</h1>
<p class="hx-page-subtitle">Registro inmutable de todas las acciones. Fuente: MongoDB Atlas.</p>

<!-- FILTROS -->
<div class="hx-card">
    <div class="hx-card-body" style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap;">
        <div class="hx-form-group" style="margin:0;flex:1;min-width:200px;">
            <input type="text" class="hx-input" placeholder="🔍 Buscar por usuario, acción o IP..." id="searchAudit">
        </div>
        <select class="hx-input" style="max-width:180px;">
            <option>Todas las acciones</option>
            <option>Accesos</option>
            <option>Validaciones</option>
            <option>Alertas</option>
        </select>
        <select class="hx-input" style="max-width:180px;">
            <option>Hoy</option>
            <option>Última semana</option>
            <option>Último mes</option>
        </select>
    </div>
</div>

<!-- ESTADÍSTICAS RÁPIDAS -->
<div class="hx-grid-4" style="margin-bottom:1.5rem;">
    <div class="hx-stat-card">
        <div class="hx-stat-label">Eventos Hoy</div>
        <div class="hx-stat-value" style="color:var(--hx-brand);">{{ count($auditLogs) }}</div>
    </div>
    <div class="hx-stat-card">
        <div class="hx-stat-label">Accesos Dashboard</div>
        <div class="hx-stat-value" style="color:var(--hx-success);">{{ collect($auditLogs)->where('action', 'dashboard_access')->count() }}</div>
    </div>
    <div class="hx-stat-card">
        <div class="hx-stat-label">Validaciones</div>
        <div class="hx-stat-value" style="color:var(--hx-accent);">{{ collect($auditLogs)->where('action', 'staff_verified')->count() }}</div>
    </div>
    <div class="hx-stat-card">
        <div class="hx-stat-label">Alertas Críticas</div>
        <div class="hx-stat-value" style="color:var(--hx-danger);">{{ collect($auditLogs)->where('action', 'staff_validation_failed')->count() }}</div>
    </div>
</div>

<!-- TABLA DE LOGS -->
<div class="hx-card">
    <div class="hx-card-header">
        <div class="hx-card-title"><i data-lucide="scroll-text" style="color:var(--hx-brand);"></i> Registro de Actividad</div>
        <button class="hx-btn hx-btn-ghost hx-btn-sm"><i data-lucide="download"></i> Exportar CSV</button>
    </div>
    <div class="hx-table-wrapper">
        <table class="hx-table">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Usuario</th>
                    <th>Acción</th>
                    <th>Detalles</th>
                    <th>IP</th>
                    <th>Riesgo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($auditLogs as $log)
                @php
                    $isDanger = in_array($log['action'] ?? '', ['staff_validation_failed', 'suspicious_access']);
                    $isSuccess = in_array($log['action'] ?? '', ['staff_verified', 'system_boot']);
                @endphp
                <tr style="{{ $isDanger ? 'background:var(--hx-danger-bg);' : '' }}">
                    <td style="font-family:monospace;font-size:0.8rem;color:var(--hx-text-muted);">{{ $log['timestamp'] ?? 'N/A' }}</td>
                    <td><strong>{{ $log['user_name'] ?? 'Sistema' }}</strong></td>
                    <td>
                        @if($isDanger)
                            <span class="hx-badge hx-badge-danger">🚨 {{ $log['action'] ?? '' }}</span>
                        @elseif($isSuccess)
                            <span class="hx-badge hx-badge-success">✅ {{ $log['action'] ?? '' }}</span>
                        @else
                            <span class="hx-badge hx-badge-brand">📋 {{ $log['action'] ?? '' }}</span>
                        @endif
                    </td>
                    <td style="font-size:0.8rem;color:var(--hx-text-muted);">{{ $log['details']['message'] ?? json_encode($log['details'] ?? []) }}</td>
                    <td style="font-family:monospace;font-size:0.8rem;">{{ $log['ip'] ?? 'N/A' }}</td>
                    <td>
                        @if($isDanger)
                            <span class="hx-badge hx-badge-danger">Alto</span>
                        @elseif($isSuccess)
                            <span class="hx-badge hx-badge-success">Seguro</span>
                        @else
                            <span class="hx-badge hx-badge-warning">Info</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                @if(empty($auditLogs))
                <tr><td colspan="6" style="text-align:center;color:var(--hx-text-muted);padding:2rem;">Sin registros de auditoría en MongoDB.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
