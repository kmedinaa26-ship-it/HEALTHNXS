@extends('layouts.medico')
@section('title', 'Médico A') @section('role_title', 'Médico Internista')
@section('sidebar_nav')
    <a href="/medico-a/dashboard" class="hx-nav-item active"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="#camas" class="hx-nav-item"><i class="fas fa-bed"></i> Mapa de Camas</a>
    <a href="#referir" class="hx-nav-item"><i class="fas fa-share"></i> Referir Paciente</a>
    <a href="#cuentas" class="hx-nav-item"><i class="fas fa-file-invoice-dollar"></i> Cuentas</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Dashboard Médico A <span class="hx-badge hx-badge-success">Interno</span></h1>

@if(session('success'))<div style="background:#EBF9F2; color:#065F46; padding:1rem; border-radius:8px; margin-bottom:1.5rem; border-left:4px solid #2D9E6A;">{{ session('success') }}</div>@endif

<!-- REFERENCIAS RECIBIDAS -->
<div class="hx-card" style="margin-bottom:1.5rem; border-left:4px solid var(--hx-info);">
    <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-inbox" style="color:var(--hx-info)"></i> Referencias Recibidas (Interconsulta)</div></div>
    <div class="hx-table-wrapper"><table class="hx-table"><thead><tr><th>Paciente</th><th>Motivo</th><th>Acción</th></tr></thead><tbody>
        @foreach($referrals as $ref)
        <tr>
            <td><strong>Pcte #{{ $ref->patient_id }}</strong></td>
            <td>{{ $ref->reason }}</td>
            <td><form action="/medico-a/farmacia" method="POST">@csrf <input type="hidden" name="patient_id" value="{{ $ref->patient_id }}"><input type="text" name="medicamento" placeholder="Receta rápida..." required style="display:inline-block; width:150px; font-size:0.8rem; height:35px;" class="hx-input"><input type="hidden" name="dosis" value="1 cada 8hrs"><button type="submit" class="hx-btn hx-btn-primary hx-btn-sm"><i class="fas fa-pills"></i> Farmacia</button></form></td>
        </tr>
        @endforeach
    </tbody></table></div>
</div>

<div class="hx-grid-2">
    <!-- MAPA DE CAMAS -->
    <div class="hx-card" id="camas">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-bed" style="color:var(--hx-accent)"></i> Estado de Camas</div></div>
        <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:0.75rem;">
            @foreach($beds as $bed)
            <div style="background:{{ $bed->status == 'free' ? 'var(--hx-success-bg)' : 'var(--hx-danger-bg)' }}; padding:0.75rem; border-radius:8px; text-align:center; border:1px solid {{ $bed->status == 'free' ? 'var(--hx-success)' : 'var(--hx-danger)' }};">
                <strong style="color:{{ $bed->status == 'free' ? 'var(--hx-success)' : 'var(--hx-danger)' }}">{{ $bed->room_number }}</strong><br>
                <span style="font-size:0.7rem; color:var(--hx-text-secondary);">{{ $bed->status == 'free' ? 'DISPONIBLE' : 'Pcte #' . ($bed->patient->id ?? 'N/A') }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <!-- FORMULARIO REFERIR PACIENTE -->
    <div class="hx-card" id="referir">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-share" style="color:var(--hx-accent)"></i> Referir a Otro Médico</div></div>
        <form action="/medico-a/referir" method="POST">@csrf
            <div class="hx-form-group">
                <label class="hx-label">Paciente Hospitalizado</label>
                <select name="patient_id" class="hx-select" required>
                    <option value="" disabled selected>Seleccionar paciente...</option>
                    @foreach($admittedPatients as $p)
                    <option value="{{ $p->patient_id }}">Pcte #{{ $p->patient_id }} (Cama: {{ $p->bed_id }})</option>
                    @endforeach
                </select>
            </div>
            <div class="hx-form-group"><label class="hx-label">Médico Destino</label><select name="to_staff_id" class="hx-select" required>@foreach($doctors as $d)<option value="{{ $d->id }}">{{ $d->role == 'medico_b' ? 'Médico B (Especialista)' : 'Médico C (Urgenciólogo)' }}</option>@endforeach</select></div>
            <div class="hx-form-group"><label class="hx-label">Motivo de Referencia</label><textarea name="reason" class="hx-textarea" rows="3" required></textarea></div>
            <button type="submit" class="hx-btn hx-btn-accent"><i class="fas fa-paper-plane"></i> Enviar Referencia</button>
        </form>
    </div>
</div>

<!-- ENVIAR CUENTAS / FACTURACIÓN -->
<div class="hx-card" id="cuentas" style="margin-top:1.5rem; border-left:4px solid var(--hx-success);">
    <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-file-invoice-dollar" style="color:var(--hx-success)"></i> Generar Cargo / Enviar a Cuentas</div></div>
    <form action="/medico-a/cargo" method="POST" style="display:grid; grid-template-columns: 2fr 1fr 1fr; gap:1rem; align-items:end;">@csrf
        <div class="hx-form-group"><label class="hx-label">Concepto (Ej. Consulta, Procedimiento)</label><input type="text" name="concept" class="hx-input" required></div>
        <div class="hx-form-group"><label class="hx-label">Monto ($)</label><input type="number" step="0.01" name="amount" class="hx-input" required></div>
        <button type="submit" class="hx-btn hx-btn-success"><i class="fas fa-cash-register"></i> Cobrar</button>
    </form>
</div>
@endsection
