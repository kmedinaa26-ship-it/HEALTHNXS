@extends('layouts.medico')
@section('title', 'Enfermería') @section('role_title', 'Enfermería')
@section('sidebar_nav')
    <a href="/enfermera/dashboard" class="hx-nav-item active"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="/enfermera/signos" class="hx-nav-item"><i class="fas fa-heartbeat"></i> Signos Vitales</a>
    <a href="/enfermera/tareas" class="hx-nav-item"><i class="fas fa-tasks"></i> Tareas Médico</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Estación de Enfermería</h1>

<div class="hx-stat-grid">
    <div class="hx-stat-card hx-stat-card-brand">
        <div class="hx-stat-label">Pacientes en Piso</div>
        <div class="hx-stat-value">{{ \App\Models\Patient::where('status', 'hospitalized')->count() }}</div>
    </div>
    <div class="hx-stat-card hx-stat-card-orange">
        <div class="hx-stat-label">Tareas Pendientes</div>
        <div class="hx-stat-value">{{ \App\Models\Indication::where('to_medico_id', 6)->where('read', false)->count() }}</div>
    </div>
</div>

<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:1.5rem;">
    <!-- Card Tareas Rápidas -->
    <div style="background:white; border:1px solid var(--hx-border); border-radius:16px; padding:1.5rem;">
        <h3 style="font-weight:800; margin-bottom:1rem; border-bottom:2px solid var(--hx-red-50); padding-bottom:0.5rem;"><i class="fas fa-bell" style="color:var(--hx-brand)"></i> Tareas Recientes</h3>
        @php $tasks = \App\Models\Indication::where('to_medico_id', 6)->where('read', false)->take(3)->get(); @endphp
        @if($tasks->isEmpty()) <p style="color:var(--hx-text-muted)">Sin tareas pendientes por el momento.</p> @endif
        @foreach($tasks as $t)
        <div style="background:var(--hx-orange-50); padding:0.75rem; border-radius:8px; margin-bottom:0.5rem; border-left:3px solid var(--hx-accent);">
            <strong style="font-size:0.85rem;">Pcte #{{ $t->patient_id }}</strong> <span class="hx-badge hx-badge-red" style="font-size:0.65rem">{{ $t->priority }}</span>
            <p style="font-size:0.8rem; color:var(--hx-text-secondary); margin-top:2px;">{{ $t->message }}</p>
        </div>
        @endforeach
        <a href="/enfermera/tareas" class="hx-btn hx-btn-primary hx-btn-sm" style="margin-top:1rem; width:100%; justify-content:center;">Ver Todas las Tareas</a>
    </div>

    <!-- Card Acceso Rápido -->
    <div style="display:flex; flex-direction:column; gap:1rem;">
        <a href="/enfermera/signos" style="text-decoration:none; color:inherit;">
            <div style="background:var(--hx-red-50); border:1px solid var(--hx-red-200); border-radius:16px; padding:1.5rem; display:flex; align-items:center; gap:1.5rem; transition:0.2s;" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform='translateX(0)'">
                <i class="fas fa-heartbeat" style="font-size:2.5rem; color:var(--hx-brand);"></i>
                <div>
                    <h3 style="font-weight:800; color:var(--hx-red-800);">Signos Vitales</h3>
                    <p style="font-size:0.85rem; color:var(--hx-red-600);">Registrar TA, FC, Temp, Talla, Peso</p>
                </div>
            </div>
        </a>
        <a href="/enfermera/tareas" style="text-decoration:none; color:inherit;">
            <div style="background:var(--hx-orange-50); border:1px solid var(--hx-orange-200); border-radius:16px; padding:1.5rem; display:flex; align-items:center; gap:1.5rem; transition:0.2s;" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform='translateX(0)'">
                <i class="fas fa-clipboard-list" style="font-size:2.5rem; color:var(--hx-accent);"></i>
                <div>
                    <h3 style="font-weight:800; color:var(--hx-orange-800);">Indicaciones Médicas</h3>
                    <p style="font-size:0.85rem; color:var(--hx-orange-600);">Revisar órdenes de Médico A y B</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
