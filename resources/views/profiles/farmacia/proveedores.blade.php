@extends('layouts.medico') @section('title', 'Proveedores') @section('role_title', 'Farmacia Central')
@section('sidebar_nav')
    <a href="/farmacia/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="/farmacia/catalogo" class="hx-nav-item"><i class="fas fa-pills"></i> Catálogo</a>
    <a href="/farmacia/entradas" class="hx-nav-item"><i class="fas fa-truck-loading"></i> Entradas</a>
    <a href="/farmacia/surtir" class="hx-nav-item"><i class="fas fa-file-prescription"></i> Surtir</a>
    <a href="/farmacia/kardex" class="hx-nav-item"><i class="fas fa-history"></i> Kardex</a>
    <a href="/farmacia/proveedores" class="hx-nav-item active"><i class="fas fa-building"></i> Proveedores</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Proveedores</h1>
<div class="hx-card">
    <form action="/farmacia/proveedores" method="POST" style="margin-bottom:1rem" class="hx-grid-2">@csrf
        <input type="text" name="name" class="hx-input" placeholder="Nombre del proveedor" required>
        <input type="text" name="contact" class="hx-input" placeholder="Contacto / Email" required>
        <button type="submit" class="hx-btn hx-btn-accent hx-btn-sm" style="height:100%"><i class="fas fa-plus"></i></button>
    </form>
    <ul style="list-style:none; font-size:0.9rem;">@foreach($suppliers as $s)<li style="padding:0.5rem 0; border-bottom:1px solid var(--hx-border)"><i class="fas fa-truck" style="color:var(--hx-accent)"></i> <strong>{{ $s->name }}</strong> - {{ $s->contact }}</li>@endforeach</ul>
</div>
@endsection
