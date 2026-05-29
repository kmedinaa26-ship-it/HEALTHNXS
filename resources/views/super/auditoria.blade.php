@extends('layouts.medico')
@section('title', 'Auditoría') @section('role_title', 'Super Admin')
@section('sidebar_nav')
    <a href="/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="/pacientes" class="hx-nav-item"><i class="fas fa-users"></i> Pacientes</a>
    <a href="/camas" class="hx-nav-item"><i class="fas fa-bed"></i> Camas</a>
    <a href="/personal" class="hx-nav-item"><i class="fas fa-id-badge"></i> Personal</a>
    <a href="/aseguradoras" class="hx-nav-item"><i class="fas fa-shield-alt"></i> Aseguradoras</a>
    <a href="/finanzas/dashboard" class="hx-nav-item"><i class="fas fa-coins"></i> Cuentas</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Auditoría del Sistema</h1>
<div class="hx-card">
    <div class="hx-table-wrapper"><table class="hx-table"><thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th></tr></thead><tbody>
        <tr><td>Hace 5 mins</td><td>Super Admin</td><td>Inicio de sesión</td></tr>
        <tr><td>Hace 10 mins</td><td>Recepcionista</td><td>Paciente admitido</td></tr>
        <tr><td>Hace 15 mins</td><td>Farmacia</td><td>Receta surtida</td></tr>
    </tbody></table></div>
</div>
@endsection
