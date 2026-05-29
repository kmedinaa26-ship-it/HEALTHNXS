@extends('layouts.medico')
@section('title', 'Altas') @section('role_title', 'Admisiones')
@section('sidebar_nav')
    <a href="/recepcion/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Panel</a>
    <a href="/recepcion/admitir" class="hx-nav-item"><i class="fas fa-user-plus"></i> Admitir</a>
    <a href="/recepcion/altas" class="hx-nav-item active"><i class="fas fa-door-open"></i> Altas</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Dar Alta a Pacientes</h1>
<div class="hx-card">
    <div class="hx-table-wrapper"><table class="hx-table"><thead><tr><th>Paciente</th><th>Cama</th><th>Médico</th><th>Motivo</th><th>Acción</th></tr></thead><tbody>
        @foreach($admissions as $a)
        <tr>
            <td><strong>{{ $a->patient->name }}</strong></td>
            <td>{{ $a->bed->room_number ?? 'N/A' }}</td>
            <td>{{ $a->doctor->name ?? 'N/A' }}</td>
            <td>{{ $a->reason }}</td>
            <td><form action="/recepcion/alta/{{ $a->patient_id }}" method="POST">@csrf <button type="submit" class="hx-btn hx-btn-danger hx-btn-sm"><i class="fas fa-sign-out-alt"></i> Dar Alta</button></form></td>
        </tr>
        @endforeach
    </tbody></table></div>
</div>
@endsection
