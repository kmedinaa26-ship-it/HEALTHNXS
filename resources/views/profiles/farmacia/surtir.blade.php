@extends('layouts.medico') @section('title', 'Surtir Recetas') @section('role_title', 'Farmacia Central')
@section('sidebar_nav')
    <a href="/farmacia/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="/farmacia/catalogo" class="hx-nav-item"><i class="fas fa-pills"></i> Catálogo</a>
    <a href="/farmacia/entradas" class="hx-nav-item"><i class="fas fa-truck-loading"></i> Entradas</a>
    <a href="/farmacia/surtir" class="hx-nav-item active"><i class="fas fa-file-prescription"></i> Surtir</a>
    <a href="/farmacia/kardex" class="hx-nav-item"><i class="fas fa-history"></i> Kardex</a>
    <a href="/farmacia/proveedores" class="hx-nav-item"><i class="fas fa-building"></i> Proveedores</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Recetas Firmadas por Surtir</h1>
<div class="hx-card">
    @if($pendingPrescriptions->isEmpty())<div style="text-align:center; padding:2rem; color:var(--hx-text-muted)"><i class="fas fa-check-circle" style="font-size:3rem; margin-bottom:1rem; color:var(--hx-success)"></i><br>No hay recetas pendientes de médicos.</div>@endif
    @foreach($pendingPrescriptions as $p)
    <div style="border:1px solid var(--hx-border); padding:1rem; border-radius:8px; margin-bottom:1rem; display:flex; justify-content:space-between; align-items:center;">
        <div><strong>Pcte #{{ $p->patient_id }}</strong> - {{ $p->medicamento }}<br><span style="font-size:0.8rem; color:var(--hx-text-muted)">{{ $p->dosis }}</span></div>
        <form action="/farmacia/surtir/{{ $p->id }}" method="POST">@csrf <button type="submit" class="hx-btn hx-btn-accent hx-btn-sm"><i class="fas fa-check"></i> Surtir</button></form>
    </div>
    @endforeach
</div>
@endsection
