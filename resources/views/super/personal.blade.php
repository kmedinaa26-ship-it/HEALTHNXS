@extends('layouts.medico')
@section('title', 'Personal') @section('role_title', 'Super Admin')
@section('sidebar_nav')
    <a href="/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="/pacientes" class="hx-nav-item"><i class="fas fa-users"></i> Pacientes</a>
    <a href="/camas" class="hx-nav-item"><i class="fas fa-bed"></i> Camas</a>
    <a href="/personal" class="hx-nav-item active"><i class="fas fa-id-badge"></i> Personal</a>
    <a href="/aseguradoras" class="hx-nav-item"><i class="fas fa-shield-alt"></i> Aseguradoras</a>
    <a href="/finanzas/dashboard" class="hx-nav-item"><i class="fas fa-coins"></i> Cuentas</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Personal del Hospital</h1>
<div class="hx-card">
    <div class="hx-table-wrapper"><table class="hx-table"><thead><tr><th>ID</th><th>Usuario</th><th>Rol</th></tr></thead><tbody>
        @foreach($staff as $s)
        <tr>
            <td>#{{ $s->id }}</td>
            <td><strong>{{ $s->user->email ?? 'N/A' }}</strong></td>
            <td><span class="hx-badge hx-badge-brand">{{ $s->role ?? 'Sin rol' }}</span></td>
        </tr>
        @endforeach
    </tbody></table></div>
</div>
@endsection
