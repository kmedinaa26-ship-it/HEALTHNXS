@extends('layouts.medico')
@section('title', 'Signos Vitales') @section('role_title', 'Enfermería')
@section('sidebar_nav')
    <a href="/enfermera/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Panel</a>
    <a href="/enfermera/signos" class="hx-nav-item active"><i class="fas fa-heartbeat"></i> Signos Vitales</a>
    <a href="/enfermera/tareas" class="hx-nav-item"><i class="fas fa-tasks"></i> Tareas Médico</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Signos Vitales y Medidas</h1>
<div class="hx-grid-2">
    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-heartbeat" style="color:var(--hx-danger)"></i> Nuevo Registro</div></div>
        <form action="/enfermera/signos-vitales" method="POST">@csrf
            <div class="hx-form-group"><label class="hx-label">Paciente</label><select name="patient_id" class="hx-select" required>@foreach($patients as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1rem;">
                <div class="hx-form-group"><label class="hx-label">Talla (cm)</label><input type="number" name="height" class="hx-input"></div>
                <div class="hx-form-group"><label class="hx-label">Peso (kg)</label><input type="number" step="0.1" name="weight" class="hx-input"></div>
                <div class="hx-form-group"><label class="hx-label">Temp (°C)</label><input type="number" step="0.1" name="temperature" class="hx-input"></div>
                <div class="hx-form-group"><label class="hx-label">FC (lpm)</label><input type="number" name="heart_rate" class="hx-input"></div>
            </div>
            <div class="hx-form-group"><label class="hx-label">TA</label><input type="text" name="blood_pressure" class="hx-input" placeholder="120/80"></div>
            <button type="submit" class="hx-btn hx-btn-primary"><i class="fas fa-save"></i> Guardar</button>
        </form>
    </div>
    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title">Últimos Registros</div></div>
        <div class="hx-table-wrapper"><table class="hx-table"><thead><tr><th>Pcte</th><th>Talla</th><th>Peso</th><th>Temp</th><th>TA</th></tr></thead><tbody>
            @foreach($vitals as $v)<tr><td>#{{ $v->patient_id }}</td><td>{{ $v->height }}</td><td>{{ $v->weight }}</td><td>{{ $v->temperature }}°C</td><td>{{ $v->blood_pressure }}</td></tr>@endforeach
        </tbody></table></div>
    </div>
</div>
@endsection
