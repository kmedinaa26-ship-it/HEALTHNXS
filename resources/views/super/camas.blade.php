@extends('layouts.medico')
@section('title', 'Camas') @section('role_title', 'Super Admin')
@section('sidebar_nav')
    <a href="/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="/pacientes" class="hx-nav-item"><i class="fas fa-users"></i> Pacientes</a>
    <a href="/camas" class="hx-nav-item active"><i class="fas fa-bed"></i> Camas</a>
    <a href="/personal" class="hx-nav-item"><i class="fas fa-id-badge"></i> Personal</a>
    <a href="/aseguradoras" class="hx-nav-item"><i class="fas fa-shield-alt"></i> Aseguradoras</a>
    <a href="/finanzas/dashboard" class="hx-nav-item"><i class="fas fa-coins"></i> Cuentas</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Mapa de Camas</h1>
<div class="hx-card">
    <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:1rem;">
        @foreach($beds as $b)
        <div style="background:{{ $b->status == 'free' ? 'var(--hx-success-bg)' : 'var(--hx-danger-bg)' }}; padding:1.5rem; border-radius:12px; text-align:center; border:2px solid {{ $b->status == 'free' ? 'var(--hx-success)' : 'var(--hx-danger)' }};">
            <i class="fas fa-bed" style="font-size:1.5rem; color:{{ $b->status == 'free' ? 'var(--hx-success)' : 'var(--hx-danger)' }}"></i>
            <h3 style="margin:0.5rem 0; color:{{ $b->status == 'free' ? 'var(--hx-success)' : 'var(--hx-danger)' }}">{{ $b->room_number }}</h3>
            <span style="font-size:0.8rem; font-weight:700; text-transform:uppercase;">{{ $b->status == 'free' ? 'Disponible' : 'Pcte #' . ($b->patient->id ?? 'N/A') }}</span>
        </div>
        @endforeach
    </div>
</div>
@endsection
