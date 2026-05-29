@extends('layouts.medico')
@section('title', 'Admitir') @section('role_title', 'Admisiones')
@section('sidebar_nav')
    <a href="/recepcion/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Panel</a>
    <a href="/recepcion/admitir" class="hx-nav-item active"><i class="fas fa-user-plus"></i> Admitir</a>
    <a href="/recepcion/altas" class="hx-nav-item"><i class="fas fa-door-open"></i> Altas</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Admitir Paciente</h1>
<div class="hx-card">
    <form action="/recepcion/admitir" method="POST">@csrf
        <div class="hx-grid-2">
            <div class="hx-form-group"><label class="hx-label">Paciente</label><select name="patient_id" class="hx-select" required>@foreach($patients as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
            <div class="hx-form-group"><label class="hx-label">Cama Disponible</label><select name="bed_id" class="hx-select" required><option value="">Seleccionar...</option>@foreach($beds as $b)<option value="{{ $b->id }}">Cama {{ $b->room_number }}</option>@endforeach</select></div>
        </div>
        <div class="hx-grid-2">
            <div class="hx-form-group"><label class="hx-label">Médico Asignado</label><select name="assigned_doctor_id" class="hx-select" required>@foreach($doctors as $d)<option value="{{ $d->id }}">{{ $d->name }} ({{ $d->level }})</option>@endforeach</select></div>
            <div class="hx-form-group"><label class="hx-label">Motivo de Ingreso</label><input type="text" name="reason" class="hx-input" required placeholder="Ej: Dolor abdominal agudo"></div>
        </div>
        <button type="submit" class="hx-btn hx-btn-primary"><i class="fas fa-check"></i> Admitir y Ocupar Cama</button>
    </form>
</div>
@endsection
