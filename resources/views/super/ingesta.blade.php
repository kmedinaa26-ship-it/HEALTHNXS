@extends('layouts.medico')
@section('title', 'Ingesta de Datos') @section('role_title', 'Centro de Seguridad')
@section('sidebar_nav')
    <a href="/dashboard" class="hx-nav-item"><i data-lucide="layout-dashboard"></i> Inicio</a>
    <a href="/personal" class="hx-nav-item"><i data-lucide="shield-check"></i> Seguridad Personal</a>
    <a href="/ingesta" class="hx-nav-item active"><i data-lucide="upload-cloud"></i> Ingesta Datos</a>
@endsection
@section('content')
<h1 class="hx-page-title">Módulo de Ingesta y Validación</h1>
<p style="color:var(--hx-text-muted); margin-bottom:2rem;">Sube el padrón de médicos oficial (CSV) para cruzar datos y verificar identidades automáticamente.</p>

@if(session('success'))<div class="hx-alert hx-alert-success"><i data-lucide="check-circle" style="width:16px;height:16px;"></i><span>{{ session('success') }}</span></div>@endif

<div class="hx-card" style="max-width: 600px;">
    <div class="hx-card-header">
        <div class="hx-card-title"><i data-lucide="file-up" style="width:18px;height:18px;color:var(--hx-accent);"></i> Cargar Padrón de Médicos</div>
    </div>
    <form action="/ingesta/padron" method="POST" enctype="multipart/form-data" style="padding:1.5rem;">
        @csrf
        <div class="hx-form-group">
            <label class="hx-label">Archivo CSV del Padrón (SEP/SSA)</label>
            <input type="file" name="datafile" class="hx-input" required accept=".csv">
            <div style="font-size:0.8rem; color:var(--hx-text-muted); margin-top:0.5rem;">
                Formato esperado: <code>cedula,nombre,especialidad,nivel,doctorado</code>
            </div>
        </div>
        <button type="submit" class="hx-btn hx-btn-brand"><i data-lucide="shield-check"></i> Verificar Identidades</button>
    </form>
</div>
@endsection
