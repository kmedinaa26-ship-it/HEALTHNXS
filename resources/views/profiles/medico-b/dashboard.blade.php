@extends('layouts.medico')
@section('title', 'Médico B') @section('role_title', 'Médico Especialista')
@section('sidebar_nav')
    <a href="/medico-b/dashboard" class="hx-nav-item active"><i class="fas fa-th-large"></i> Inicio</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Dashboard Médico B <span class="hx-badge hx-badge-blue">Especialista</span></h1>

@if(session('success'))<div style="background:#EBF9F2; color:#065F46; padding:1rem; border-radius:8px; margin-bottom:1.5rem; border-left:4px solid #2D9E6A;">{{ session('success') }}</div>@endif

<div class="hx-grid-2">
    <!-- REFERENCIAS RECIBIDAS -->
    <div class="hx-card" style="border-left:4px solid var(--hx-info);">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-inbox" style="color:var(--hx-info)"></i> Interconsultas Recibidas</div></div>
        <div class="hx-table-wrapper"><table class="hx-table"><thead><tr><th>Paciente</th><th>Motivo</th></tr></thead><tbody>
            @foreach($referrals as $ref)
            <tr>
                <td><strong>Pcte #{{ $ref->patient_id }}</strong></td>
                <td>{{ $ref->reason }}</td>
            </tr>
            @endforeach
            @if($referrals->isEmpty())
            <tr><td colspan="2" style="text-align:center; color:var(--hx-text-muted);">Sin interconsultas pendientes</td></tr>
            @endif
        </tbody></table></div>
    </div>

    <!-- APROBAR RECETAS -->
    <div class="hx-card" style="border-left:4px solid var(--hx-accent);">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-file-prescription" style="color:var(--hx-accent)"></i> Recetas por Aprobar</div></div>
        <div class="hx-table-wrapper"><table class="hx-table"><thead><tr><th>Pcte</th><th>Medicamento</th><th>Acción</th></tr></thead><tbody>
            @foreach($pendingApprovals as $p)
            <tr>
                <td><strong>Pcte #{{ $p->patient_id }}</strong></td>
                <td>{{ $p->medicamento }}</td>
                <td>
                    <form action="/medico-b/aprobar/{{ $p->id }}" method="POST">@csrf
                        <button type="submit" class="hx-btn hx-btn-success hx-btn-sm"><i class="fas fa-check"></i> Aprobar</button>
                    </form>
                </td>
            </tr>
            @endforeach
            @if($pendingApprovals->isEmpty())
            <tr><td colspan="3" style="text-align:center; color:var(--hx-text-muted);">Sin recetas por aprobar</td></tr>
            @endif
        </tbody></table></div>
    </div>
</div>

<!-- REFERIR A MÉDICO C -->
<div class="hx-card" style="margin-top:1.5rem;">
    <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-share" style="color:var(--hx-brand)"></i> Referir a Urgencias (Médico C)</div></div>
    <form action="/medico-b/referir" method="POST" style="display:grid; grid-template-columns: 1fr 1fr 2fr auto; gap:1rem; align-items:end;">@csrf
        <div class="hx-form-group"><label class="hx-label">Paciente</label><select name="patient_id" class="hx-select" required><option value="" disabled selected>Seleccionar...</option>@foreach($myPatients as $p)<option value="{{ $p->patient_id }}">Pcte #{{ $p->patient_id }}</option>@endforeach</select></div>
        <div class="hx-form-group"><label class="hx-label">Médico C</label><select name="to_staff_id" class="hx-select" required>@foreach($doctorsC as $d)<option value="{{ $d->id }}">Urgenciólogo #{{ $d->id }}</option>@endforeach</select></div>
        <div class="hx-form-group"><label class="hx-label">Motivo de Urgencia</label><input type="text" name="reason" class="hx-input" required placeholder="Ej. Dolor agudo en abdomen..."></div>
        <button type="submit" class="hx-btn hx-btn-accent"><i class="fas fa-paper-plane"></i> Referir</button>
    </form>
</div>
@endsection
