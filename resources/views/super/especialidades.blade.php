@extends('layouts.medico')
@section('title', 'Especialidades') @section('role_title', 'Super Admin')
@section('sidebar_nav')
    <a href="/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="/pacientes" class="hx-nav-item"><i class="fas fa-users"></i> Pacientes</a>
    <a href="/camas" class="hx-nav-item"><i class="fas fa-bed"></i> Camas</a>
    <a href="/personal" class="hx-nav-item"><i class="fas fa-id-badge"></i> Personal</a>
    <a href="/aseguradoras" class="hx-nav-item"><i class="fas fa-shield-alt"></i> Aseguradoras</a>
    <a href="/finanzas/dashboard" class="hx-nav-item"><i class="fas fa-coins"></i> Cuentas</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Especialidades Médicas</h1>
<div class="hx-grid-2">
    <div class="hx-card"><h3><i class="fas fa-eye" style="color:var(--hx-brand)"></i> Oftalmología</h3><p>Ficha de refracción, PIO, Agudeza Visual, CIE-10.</p></div>
    <div class="hx-card"><h3><i class="fas fa-flask" style="color:var(--hx-accent)"></i> Laboratorio</h3><p>Perfiles, biometrías, coproparasitoscópicos.</p></div>
    <div class="hx-card"><h3><i class="fas fa-x-ray" style="color:var(--hx-info)"></i> Imagenología</h3><p>Radiografías, Resonancias, Ultrasonidos.</p></div>
    <div class="hx-card"><h3><i class="fas fa-heartbeat" style="color:var(--hx-danger)"></i> Urgencias</h3><p>Atención inmediata, choque, trauma.</p></div>
</div>
@endsection
