@extends('layouts.medico')
@section('title', 'Mapa de Camas')
@section('role_title', 'Operaciones Hospitalarias')
@section('nav_camas', 'active')

@section('content')
<h1 class="hx-page-title">Asignación Inteligente de Camas</h1>
<p class="hx-page-subtitle">Mapa visual del hospital y asignación de pacientes.</p>

@if(session('success'))<div class="hx-alert hx-alert-success"><i data-lucide="check-circle" style="width:16px;height:16px;"></i><span>{{ session('success') }}</span></div>@endif

<div class="hx-grid-4" style="margin-bottom:1.5rem;">
    <div class="hx-stat-card success"><div class="hx-stat-label">Camas Libres</div><div class="hx-stat-value">{{ $freeBeds }}</div></div>
    <div class="hx-stat-card danger"><div class="hx-stat-label">Camas Ocupadas</div><div class="hx-stat-value">{{ $occupiedBeds }}</div></div>
    <div class="hx-stat-card orange"><div class="hx-stat-label">Pacientes en Espera</div><div class="hx-stat-value">{{ $patientsWaiting->count() }}</div></div>
    <div class="hx-stat-card brand">
        <div class="hx-stat-label">Agregar Cama</div>
        <form action="/camas/store" method="POST" style="display:flex;gap:0.5rem;margin-top:0.5rem;">
            @csrf <input type="text" name="code" placeholder="Ej: P1-04" class="hx-input" style="padding:0.3rem;" required>
            <input type="text" name="floor" placeholder="Piso" class="hx-input" style="width:60px;padding:0.3rem;" required>
            <input type="text" name="zone" placeholder="Zona" class="hx-input" style="width:80px;padding:0.3rem;" required>
            <button type="submit" class="hx-btn hx-btn-brand hx-btn-sm"><i data-lucide="plus"></i></button>
        </form>
    </div>
</div>

@foreach($beds as $zoneName => $zoneBeds)
<div class="hx-card">
    <div class="hx-card-header">
        <div class="hx-card-title">
            @if($zoneName == 'UCI') <i data-lucide="heart-pulse" style="color:var(--hx-danger);"></i> 
            @elseif($zoneName == 'Urgencias') <i data-lucide="siren" style="color:var(--hx-accent);"></i> 
            @else <i data-lucide="bed-double" style="color:var(--hx-brand);"></i> @endif
            {{ $zoneName }} ({{ $zoneBeds->count() }} camas)
        </div>
    </div>
    <div class="hx-card-body" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem;">
        @foreach($zoneBeds as $bed)
        <div class="hx-bed-card {{ $bed->status }}">
            <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem;">
                <strong>{{ $bed->code }}</strong>
                @if($bed->status == 'free') <span class="hx-badge hx-badge-success">Libre</span>
                @elseif($bed->status == 'occupied') <span class="hx-badge hx-badge-danger">Ocupada</span>
                @elseif($bed->status == 'reserved') <span class="hx-badge hx-badge-warning">Reservada</span>
                @else <span class="hx-badge" style="background:#f1f5f9;">Mantenimiento</span>
                @endif
            </div>
            
            @if($bed->status == 'occupied' && $bed->patient)
                <div style="font-size:0.85rem;margin-bottom:0.5rem;">
                    <strong>Paciente:</strong> {{ $bed->patient->name }}<br>
                    <span style="font-size:0.75rem;color:var(--hx-text-muted);">{{ $bed->patient->diagnosis ?? 'Sin diagnóstico' }}</span>
                </div>
                <form action="/camas/discharge/{{ $bed->id }}" method="POST">@csrf <button type="submit" class="hx-btn hx-btn-success hx-btn-sm" style="width:100%;justify-content:center;"><i data-lucide="log-out"></i> Dar de Alta / Liberar</button></form>
            @elseif($bed->status == 'free' && $patientsWaiting->count() > 0)
                <form action="/camas/assign/{{ $bed->id }}" method="POST" style="display:flex;flex-direction:column;gap:0.5rem;">
                    @csrf
                    <select name="patient_id" class="hx-input" style="font-size:0.8rem;" required>
                        <option value="" disabled selected>Asignar paciente...</option>
                        @foreach($patientsWaiting as $pw)
                        <option value="{{ $pw->id }}">{{ $pw->name }} ({{ $pw->status == 'critical' ? '🔴 Crítico' : '🟡 Espera' }})</option>
                        @endforeach
                    </select>
                    <button type="submit" class="hx-btn hx-btn-brand hx-btn-sm" style="width:100%;justify-content:center;"><i data-lucide="user-plus"></i> Asignar</button>
                </form>
            @elseif($bed->status == 'free')
                <p style="font-size:0.8rem;color:var(--hx-text-muted);text-align:center;">Sin pacientes en espera</p>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endsection
