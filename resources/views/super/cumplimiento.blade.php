@extends('layouts.medico')
@section('title', 'Cumplimiento Normativo')
@section('role_title', 'Centro de Cumplimiento')
@section('nav_cumplimiento', 'active')

@section('content')
<h1 class="hx-page-title">Cumplimiento y Normativas</h1>
<p class="hx-page-subtitle">COFEPRIS, NOM-024-SSA3, NOM-004-SSA3 y auditorías pendientes.</p>

<!-- ESTADO GENERAL -->
<div class="hx-grid-3" style="margin-bottom:1.5rem;">
    <div class="hx-stat-card danger">
        <div class="hx-stat-label">Cumplimiento Global</div>
        <div class="hx-stat-value">62%</div>
        <div class="hx-progress" style="margin-top:0.5rem;"><div class="hx-progress-bar" style="width:62%;background:var(--hx-danger);"></div></div>
    </div>
    <div class="hx-stat-card orange">
        <div class="hx-stat-label">Auditorías Pendientes</div>
        <div class="hx-stat-value">4</div>
    </div>
    <div class="hx-stat-card">
        <div class="hx-stat-label">Documentos Vencidos</div>
        <div class="hx-stat-value" style="color:var(--hx-danger);">7</div>
    </div>
</div>

<div class="hx-grid-2">
    <!-- NORMATIVAS -->
    <div class="hx-card">
        <div class="hx-card-header">
            <div class="hx-card-title"><i data-lucide="gavel" style="color:var(--hx-accent);"></i> Estado de Normativas</div>
        </div>
        <div class="hx-table-wrapper">
            <table class="hx-table">
                <thead><tr><th>Normativa</th><th>Estado</th><th>Vencimiento</th></tr></thead>
                <tbody>
                    <tr>
                        <td><strong>NOM-024-SSA3</strong><br><span style="font-size:0.7rem;color:var(--hx-text-muted);">Sistemas de información en salud</span></td>
                        <td><span class="hx-badge hx-badge-warning">Parcial</span></td>
                        <td>15 Ago 2026</td>
                    </tr>
                    <tr>
                        <td><strong>NOM-004-SSA3</strong><br><span style="font-size:0.7rem;color:var(--hx-text-muted);">Expediente clínico</span></td>
                        <td><span class="hx-badge hx-badge-success">Cumple</span></td>
                        <td>Vigente</td>
                    </tr>
                    <tr>
                        <td><strong>COFEPRIS</strong><br><span style="font-size:0.7rem;color:var(--hx-text-muted);">Licencia sanitaria</span></td>
                        <td><span class="hx-badge hx-badge-danger">Vencida</span></td>
                        <td style="color:var(--hx-danger);font-weight:600;">Vencida 10 May</td>
                    </tr>
                    <tr>
                        <td><strong>NOM-001-SSA3</strong><br><span style="font-size:0.7rem;color:var(--hx-text-muted);">Organización de servicios</span></td>
                        <td><span class="hx-badge hx-badge-warning">Parcial</span></td>
                        <td>30 Sep 2026</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- CERTIFICACIONES EXPIRANDO -->
    <div class="hx-card">
        <div class="hx-card-header">
            <div class="hx-card-title"><i data-lucide="award" style="color:var(--hx-danger);"></i> Certificaciones Expirando</div>
        </div>
        <div class="hx-table-wrapper">
            <table class="hx-table">
                <thead><tr><th>Personal</th><th>Certificación</th><th>Expira</th><th>Acción</th></tr></thead>
                <tbody>
                    <tr style="background:var(--hx-danger-bg);">
                        <td><strong>Dr. Pérez</strong></td><td>Cédula Profesional</td>
                        <td style="color:var(--hx-danger);font-weight:600;">Vencida</td>
                        <td><button class="hx-btn hx-btn-danger hx-btn-sm">Renovar</button></td>
                    </tr>
                    <tr style="background:var(--hx-danger-bg);">
                        <td><strong>Enf. García</strong></td><td>Certificación Enfermería</td>
                        <td style="color:var(--hx-danger);">5 días</td>
                        <td><button class="hx-btn hx-btn-danger hx-btn-sm">Renovar</button></td>
                    </tr>
                    <tr>
                        <td><strong>Dr. Strange</strong></td><td>Especialidad Neuro</td>
                        <td style="color:var(--hx-warning);">28 días</td>
                        <td><button class="hx-btn hx-btn-ghost hx-btn-sm">Programar</button></td>
                    </tr>
                    <tr>
                        <td><strong>Bioquím. López</strong></td><td>Licencia Sanitaria</td>
                        <td style="color:var(--hx-warning);">45 días</td>
                        <td><button class="hx-btn hx-btn-ghost hx-btn-sm">Programar</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- AUDITORÍAS PENDIENTES -->
<div class="hx-card">
    <div class="hx-card-header">
        <div class="hx-card-title"><i data-lucide="clipboard-check" style="color:var(--hx-brand);"></i> Auditorías Programadas</div>
    </div>
    <div class="hx-table-wrapper">
        <table class="hx-table">
            <thead><tr><th>Auditoría</th><th>Tipo</th><th>Fecha Programada</th><th>Responsable</th><th>Estado</th></tr></thead>
            <tbody>
                <tr>
                    <td><strong>Revisión de Expedientes Q2</strong></td><td>Interna</td><td>10 Jun 2026</td><td>Dir. Médica</td>
                    <td><span class="hx-badge hx-badge-warning">Pendiente</span></td>
                </tr>
                <tr>
                    <td><strong>Auditoría COFEPRIS Anual</strong></td><td>Externa</td><td>25 Jul 2026</td><td>Compliance</td>
                    <td><span class="hx-badge hx-badge-brand">Preparando</span></td>
                </tr>
                <tr>
                    <td><strong>Inventario Farmacia Físico</strong></td><td>Interna</td><td>05 Jun 2026</td><td>Farmacia</td>
                    <td><span class="hx-badge hx-badge-danger">Atrasada</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
