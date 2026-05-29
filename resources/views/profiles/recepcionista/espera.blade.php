@extends('layouts.medico')
@section('title', 'Sala de Espera') @section('role_title', 'Admisiones')
@section('sidebar_nav')
    <a href="/recepcion/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="/recepcion/espera" class="hx-nav-item active"><i class="fas fa-hourglass-half"></i> Sala de Espera</a>
    <a href="/recepcion/admitir" class="hx-nav-item"><i class="fas fa-user-plus"></i> Admitir</a>
    <a href="/recepcion/altas" class="hx-nav-item"><i class="fas fa-door-open"></i> Altas</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Sala de Espera <span class="hx-badge hx-badge-orange">Fila Activa</span></h1>

<div class="hx-grid-2">
    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-user-clock" style="color:var(--hx-accent)"></i> Agregar a la Fila</div></div>
        <form action="/recepcion/espera" method="POST">@csrf
            <div class="hx-form-group"><label class="hx-label">Paciente</label><select name="patient_id" class="hx-select" required>@foreach($patients as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
            <div class="hx-form-group"><label class="hx-label">Motivo de Consulta</label><input type="text" name="reason" class="hx-input" required placeholder="Ej: Dolor abdominal agudo"></div>
            <button type="submit" class="hx-btn hx-btn-accent"><i class="fas fa-plus"></i> Encolar Paciente</button>
        </form>
    </div>

    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-list-ol" style="color:var(--hx-brand)"></i> Pacientes en Espera ({{ $freeBeds }} Camas Disponibles)</div></div>
        
        @if($waitingList->isEmpty())
        <div style="text-align:center; padding:3rem; color:var(--hx-text-muted);">
            <i class="fas fa-coffee" style="font-size:3rem; margin-bottom:1rem; color:var(--hx-warm-300)"></i><br>
            No hay pacientes en la sala de espera.
        </div>
        @endif

        @foreach($waitingList as $w)
        <div style="border:1px solid {{ $w->created_at->diffInMinutes() >= 5 ? 'var(--hx-danger)' : 'var(--hx-border)' }}; background:{{ $w->created_at->diffInMinutes() >= 5 ? 'var(--hx-danger-bg)' : 'white' }}; border-radius:12px; padding:1rem; margin-bottom:1rem; display:flex; justify-content:space-between; align-items:center;">
            <div>
                <strong>{{ $w->patient->name }}</strong> <span class="hx-badge {{ $w->created_at->diffInMinutes() >= 5 ? 'hx-badge-red' : 'hx-badge-info' }}">
                    {{ $w->created_at->diffInMinutes() >= 5 ? 'URGENTE ( >5 min )' : $w->created_at->diffForHumans() }}
                </span><br>
                <span style="font-size:0.85rem; color:var(--hx-text-secondary)">{{ $w->reason }}</span>
            </div>
            <form action="/recepcion/llamar/{{ $w->id }}" method="POST">@csrf 
                <button type="submit" class="hx-btn hx-btn-primary" {{ $freeBeds == 0 ? 'disabled' : '' }}>
                    <i class="fas fa-bullhorn"></i> Llamar y Asignar
                </button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection
