@extends('layouts.medico')
@section('title', 'Recepción') @section('role_title', 'Admisiones')
@section('sidebar_nav')
    <a href="/recepcion/dashboard" class="hx-nav-item active"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="/recepcion/espera" class="hx-nav-item"><i class="fas fa-hourglass-half"></i> Sala de Espera</a>
    <a href="/recepcion/admitir" class="hx-nav-item"><i class="fas fa-user-plus"></i> Admitir</a>
    <a href="/recepcion/altas" class="hx-nav-item"><i class="fas fa-door-open"></i> Altas</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Módulo de Admisiones</h1>
<div class="hx-stat-grid">
    <div class="hx-stat-card hx-stat-card-brand"><div class="hx-stat-label">Camas Libres</div><div class="hx-stat-value">{{ \App\Models\Bed::where('status', 'free')->count() }}</div></div>
    <div class="hx-stat-card hx-stat-card-orange"><div class="hx-stat-label">En Espera</div><div class="hx-stat-value">{{ \App\Models\WaitingRoom::where('status', 'waiting')->count() }}</div></div>
</div>
<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:1.5rem;">
    <a href="/recepcion/espera" style="text-decoration:none; color:inherit;">
        <div style="background:white; border:2px solid var(--hx-border); border-radius:16px; padding:2rem; text-align:center; transition:0.2s; cursor:pointer;" onmouseover="this.style.borderColor='var(--hx-warning)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--hx-border)'; this.style.transform='translateY(0)'">
            <i class="fas fa-hourglass-half" style="font-size:3rem; color:var(--hx-warning); margin-bottom:1rem;"></i>
            <h2 style="font-size:1.2rem; font-weight:800;">Sala de Espera</h2>
            <p style="color:var(--hx-text-muted); margin-top:0.5rem;">Gestiona filas y asigna consultorios.</p>
        </div>
    </a>
    <a href="/recepcion/admitir" style="text-decoration:none; color:inherit;">
        <div style="background:white; border:2px solid var(--hx-border); border-radius:16px; padding:2rem; text-align:center; transition:0.2s; cursor:pointer;" onmouseover="this.style.borderColor='var(--hx-accent)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--hx-border)'; this.style.transform='translateY(0)'">
            <i class="fas fa-user-plus" style="font-size:3rem; color:var(--hx-accent); margin-bottom:1rem;"></i>
            <h2 style="font-size:1.2rem; font-weight:800;">Admisiones Directas</h2>
            <p style="color:var(--hx-text-muted); margin-top:0.5rem;">Ingreso rápido a hospitalización.</p>
        </div>
    </a>
    <a href="/recepcion/altas" style="text-decoration:none; color:inherit;">
        <div style="background:white; border:2px solid var(--hx-border); border-radius:16px; padding:2rem; text-align:center; transition:0.2s; cursor:pointer;" onmouseover="this.style.borderColor='var(--hx-success)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--hx-border)'; this.style.transform='translateY(0)'">
            <i class="fas fa-door-open" style="font-size:3rem; color:var(--hx-success); margin-bottom:1rem;"></i>
            <h2 style="font-size:1.2rem; font-weight:800;">Dar de Alta</h2>
            <p style="color:var(--hx-text-muted); margin-top:0.5rem;">Libera camas y finaliza estancias.</p>
        </div>
    </a>
</div>
@endsection
