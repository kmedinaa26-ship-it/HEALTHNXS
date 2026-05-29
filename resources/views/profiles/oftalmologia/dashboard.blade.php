@extends('layouts.medico')
@section('title', 'Oftalmología') @section('role_title', 'Especialidad')
@section('sidebar_nav')
    <a href="/oftalmologia/dashboard" class="hx-nav-item active"><i class="fas fa-eye"></i> Consulta</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Oftalmología <span class="hx-badge hx-badge-info">Expediente Clínico</span></h1>

<div class="hx-grid-2">
    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-notes-medical" style="color:var(--hx-info)"></i> Nota de Evolución</div></div>
        <form action="/oftalmologia/guardar" method="POST">@csrf
            <div class="hx-form-group"><label class="hx-label">Paciente</label><select name="patient_id" class="hx-select" required>@foreach($patients as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
            <div class="hx-form-group"><label class="hx-label">Motivo de Consulta</label><input type="text" name="reason" class="hx-input" required></div>
            
            <h4 style="margin:1rem 0 0.5rem; color:var(--hx-accent); font-weight:800;">Antecedentes (Estructura NoSQL)</h4>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:0.5rem;">
                <input type="text" name="ant_heredo" class="hx-input" placeholder="Heredofamiliares (Diabetes, Glaucoma)">
                <input type="text" name="ant_personales" class="hx-input" placeholder="Personales Patológicos">
                <input type="text" name="ant_oftalmo" class="hx-input" placeholder="Oftalmológicos (Cirugías previas)">
                <input type="text" name="ant_alergias" class="hx-input" placeholder="Alergias">
            </div>

            <h4 style="margin:1rem 0 0.5rem; color:var(--hx-brand); font-weight:800;">Exploración Física Ocular</h4>
            <textarea name="physical_exploration" class="hx-textarea" rows="2" placeholder="Hallazgos físicos..."></textarea>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:0.5rem; margin-top:0.5rem;">
                <div class="hx-form-group"><label class="hx-label">PIO OD (mmHg)</label><input type="number" step="0.01" name="pio_od" class="hx-input" placeholder="22.00"></div>
                <div class="hx-form-group"><label class="hx-label">PIO OI (mmHg)</label><input type="number" step="0.01" name="pio_oi" class="hx-input" placeholder="18.00"></div>
                <div class="hx-form-group"><label class="hx-label">Agudeza Visual OD</label><input type="text" name="av_od" class="hx-input" placeholder="20/40"></div>
                <div class="hx-form-group"><label class="hx-label">Agudeza Visual OI</label><input type="text" name="av_oi" class="hx-input" placeholder="20/20"></div>
            </div>
            <input type="text" name="refraccion" class="hx-input" placeholder="Refracción Final (Ej: OD -2.00 OI -1.50)" style="margin-top:0.5rem;">

            <h4 style="margin:1rem 0 0.5rem; color:var(--hx-danger); font-weight:800;">Diagnóstico CIE-10</h4>
            <div style="display:grid; grid-template-columns: 1fr 2fr; gap:0.5rem;">
                <input type="text" name="diagnosis_cie10" class="hx-input" placeholder="Código H00.1">
                <input type="text" name="diagnosis_desc" class="hx-input" placeholder="Descripción (Ej: Chalazion)">
            </div>

            <div class="hx-form-group" style="margin-top:1rem;"><label class="hx-label">Medicamentos e Indicaciones (Receta)</label><textarea name="prescription" class="hx-textarea" rows="2"></textarea></div>
            
            <button type="submit" class="hx-btn hx-btn-primary"><i class="fas fa-save"></i> Guardar Nota de Evolución</button>
        </form>
    </div>

    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-history" style="color:var(--hx-warm-600)"></i> Historial de Evoluciones ({{ $records->count() }} Notas)</div></div>
        @foreach($records as $r)
        <div style="border-left:3px solid var(--hx-info); background:var(--hx-info-bg); padding:1rem; border-radius:8px; margin-bottom:1rem;">
            <div style="display:flex; justify-content:space-between"><strong>Pcte #{{ $r->patient_id }}</strong> <span style="font-size:0.8rem; color:var(--hx-text-muted)">{{ $r->visit_date->format('d M Y') }}</span></div>
            <p style="font-size:0.85rem; margin-top:0.5rem"><strong>Motivo:</strong> {{ $r->reason }}</p>
            @if($r->specialty_data)<p style="font-size:0.85rem;"><strong>PIO:</strong> OD {{ $r->specialty_data['pio_od'] ?? 'N/A' }} / OI {{ $r->specialty_data['pio_oi'] ?? 'N/A' }}</p>@endif
            <p style="font-size:0.85rem; color:var(--hx-danger)"><strong>DX:</strong> {{ $r->diagnosis_desc }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection
