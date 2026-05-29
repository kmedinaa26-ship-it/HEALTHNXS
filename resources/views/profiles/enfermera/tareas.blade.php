@extends('layouts.medico')
@section('title', 'Tareas') @section('role_title', 'Enfermería')
@section('sidebar_nav')
    <a href="/enfermera/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Panel</a>
    <a href="/enfermera/signos" class="hx-nav-item"><i class="fas fa-heartbeat"></i> Signos Vitales</a>
    <a href="/enfermera/tareas" class="hx-nav-item active"><i class="fas fa-tasks"></i> Tareas Médico</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Tareas Indicadas por Médicos</h1>
@if($tasks->isEmpty())<div class="hx-card" style="padding:2rem; text-align:center; color:var(--hx-text-muted)"><i class="fas fa-clipboard-check" style="font-size:2rem; margin-bottom:1rem; color:var(--hx-success)"></i><br>Sin tareas pendientes.</div>@endif
@foreach($tasks as $t)
<div class="hx-card" style="border-left: 4px solid {{ $t->priority == 'urgente' ? 'var(--hx-danger)' : 'var(--hx-accent)' }}">
    <div style="display:flex; justify-content:space-between; align-items:center">
        <div>
            <strong>Paciente #{{ $t->patient_id }}</strong> <span class="hx-badge {{ $t->priority == 'urgente' ? 'hx-badge-red' : 'hx-badge-orange' }}">{{ $t->priority }}</span><br>
            <p style="margin-top:0.5rem">{{ $t->message }}</p>
        </div>
        <form action="/enfermera/tarea-completada/{{ $t->id }}" method="POST">@csrf <button type="submit" class="hx-btn hx-btn-accent hx-btn-sm"><i class="fas fa-check"></i> Realizado</button></form>
    </div>
</div>
@endforeach
@endsection
