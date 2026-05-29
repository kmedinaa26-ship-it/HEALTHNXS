@extends('layouts.medico') @section('title', 'Entradas') @section('role_title', 'Farmacia Central')
@section('sidebar_nav')
    <a href="/farmacia/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="/farmacia/catalogo" class="hx-nav-item"><i class="fas fa-pills"></i> Catálogo</a>
    <a href="/farmacia/entradas" class="hx-nav-item active"><i class="fas fa-truck-loading"></i> Entradas</a>
    <a href="/farmacia/surtir" class="hx-nav-item"><i class="fas fa-file-prescription"></i> Surtir</a>
    <a href="/farmacia/kardex" class="hx-nav-item"><i class="fas fa-history"></i> Kardex</a>
    <a href="/farmacia/proveedores" class="hx-nav-item"><i class="fas fa-building"></i> Proveedores</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Registrar Entrada de Almacén</h1>
<div class="hx-card">
    <form action="/farmacia/entrada-almacen" method="POST">@csrf
        <div class="hx-form-group"><label class="hx-label">Medicamento</label><select name="cuadro_basico_id" class="hx-select" required>@foreach($stock as $s)<option value="{{ $s->id }}">{{ $s->nombre_medicamento }}</option>@endforeach</select></div>
        <div class="hx-grid-2">
            <div class="hx-form-group"><label class="hx-label">Cantidad</label><input type="number" name="quantity" class="hx-input" required></div>
            <div class="hx-form-group"><label class="hx-label">Lote</label><input type="text" name="lote" class="hx-input" required></div>
        </div>
        <div class="hx-form-group"><label class="hx-label">Fecha Caducidad</label><input type="date" name="expiry_date" class="hx-input" required></div>
        <button type="submit" class="hx-btn hx-btn-primary"><i class="fas fa-plus"></i> Registrar Entrada</button>
    </form>
</div>
@endsection
