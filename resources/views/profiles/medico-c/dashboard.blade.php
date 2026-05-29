@extends('layouts.medico')

@section('title', 'Pasante C')

@section('role_title', 'Nivel C - Pasante')

@section('sidebar_nav')
    <a href="/medico-c/dashboard" class="hx-nav-item active"><i class="fas fa-th-large"></i> Mi Ronda</a>
    <a href="#vitals" class="hx-nav-item"><i class="fas fa-heartbeat"></i> Signos Vitales</a>
    <a href="#recetas" class="hx-nav-item"><i class="fas fa-file-prescription"></i> Sugerir Receta</a>
@endsection

@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Ronda de Pasante <span class="hx-badge hx-badge-red">Supervisado</span></h1>

<div class="hx-stat-grid">
    <div class="hx-stat-card hx-stat-card-orange">
        <div class="hx-stat-label">Pacientes en Ronda</div>
        <div class="hx-stat-value">{{ $beds->count() }}</div>
    </div>
</div>

<div class="hx-grid-2">
    <!-- TOMA DE SIGNOS VITALES -->
    <div class="hx-card" id="vitals">
        <div class="hx-card-header">
            <div class="hx-card-title"><i class="fas fa-heartbeat" style="color:var(--hx-brand)"></i> Registrar Signos Vitales</div>
        </div>
        <form action="/medico-c/signos-vitales" method="POST">
            @csrf
            <div class="hx-form-group">
                <label class="hx-label">Paciente</label>
                <select name="patient_id" class="hx-select" required>
                    @foreach($patients as $pat) <option value="{{ $pat->id }}">{{ $pat->name }}</option> @endforeach
                </select>
            </div>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1rem;">
                <div class="hx-form-group">
                    <label class="hx-label">Temperatura (°C)</label>
                    <input type="number" step="0.1" name="temperature" class="hx-input" placeholder="36.5">
                </div>
                <div class="hx-form-group">
                    <label class="hx-label">Frecuencia Cardíaca</label>
                    <input type="number" name="heart_rate" class="hx-input" placeholder="80">
                </div>
            </div>
            <div class="hx-form-group">
                <label class="hx-label">Tensión Arterial</label>
                <input type="text" name="blood_pressure" class="hx-input" placeholder="120/80">
            </div>
            <div class="hx-form-group">
                <label class="hx-label">Notas Rápidas</label>
                <textarea name="notes" class="hx-textarea" rows="2" placeholder="Paciente estable, refiere dolor leve..."></textarea>
            </div>
            <button type="submit" class="hx-btn hx-btn-primary"><i class="fas fa-clipboard-check"></i> Guardar Signos</button>
        </form>

        <div style="margin-top:1.5rem;">
            <h4 style="font-size:0.85rem; font-weight:700; margin-bottom:0.5rem; color:var(--hx-text-secondary);">Últimos que registré:</h4>
            @foreach($vitals as $v)
            <div style="border-left:3px solid var(--hx-accent); padding:0.5rem 1rem; background:var(--hx-orange-50); margin-bottom:0.5rem; font-size:0.85rem;">
                <strong>Paciente #{{ $v->patient_id }}</strong> | Tª: {{ $v->temperature }}°C | FC: {{ $v->heart_rate }} | TA: {{ $v->blood_pressure }}
            </div>
            @endforeach
        </div>
    </div>

    <!-- SUGERENCIA DE RECETA (Debe aprobar B y A) -->
    <div class="hx-card" id="recetas">
        <div class="hx-card-header">
            <div class="hx-card-title"><i class="fas fa-file-prescription" style="color:var(--hx-accent)"></i> Sugerir Receta Médica</div>
        </div>
        <div class="hx-alert hx-alert-danger" style="margin-bottom:1rem;">
            <strong>Atención:</strong> Tus recetas serán revisadas por el Médico General (B) y luego firmadas por el Especialista (A).
        </div>
        <form action="/medico-c/sugerir-receta" method="POST">
            @csrf
            <div class="hx-form-group">
                <label class="hx-label">Paciente</label>
                <select name="patient_id" class="hx-select" required>
                    @foreach($patients as $pat) <option value="{{ $pat->id }}">{{ $pat->name }}</option> @endforeach
                </select>
            </div>
            <div class="hx-form-group">
                <label class="hx-label">Medicamento</label>
                <input type="text" name="medicamento" class="hx-input" required placeholder="Ej: Paracetamol 500mg">
            </div>
            <div class="hx-form-group">
                <label class="hx-label">Dosis / Frecuencia</label>
                <input type="text" name="dosis" class="hx-input" required placeholder="Ej: 1 tableta cada 8 horas">
            </div>
            <button type="submit" class="hx-btn hx-btn-accent"><i class="fas fa-paper-plane"></i> Enviar Sugerencia</button>
        </form>
    </div>
</div>
@endsection
