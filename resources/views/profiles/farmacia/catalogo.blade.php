@extends('layouts.medico') @section('title', 'Catálogo') @section('role_title', 'Farmacia Central')
@section('sidebar_nav')
    <a href="/farmacia/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="/farmacia/catalogo" class="hx-nav-item active"><i class="fas fa-pills"></i> Catálogo</a>
    <a href="/farmacia/entradas" class="hx-nav-item"><i class="fas fa-truck-loading"></i> Entradas</a>
    <a href="/farmacia/surtir" class="hx-nav-item"><i class="fas fa-file-prescription"></i> Surtir</a>
    <a href="/farmacia/kardex" class="hx-nav-item"><i class="fas fa-history"></i> Kardex</a>
    <a href="/farmacia/proveedores" class="hx-nav-item"><i class="fas fa-building"></i> Proveedores</a>
@endsection
@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
    <h1 style="font-size:1.75rem; font-weight:800;">Catálogo Maestro</h1>
    <a href="/farmacia/dashboard" class="hx-btn hx-btn-ghost"><i class="fas fa-arrow-left"></i> Volver</a>
</div>

<div class="hx-grid-2">
    <div class="hx-card" style="border:2px solid var(--hx-success);">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-plus-circle" style="color:var(--hx-success)"></i> Registrar Nueva Existencia</div></div>
        <form action="/farmacia/nuevo-medicamento" method="POST">@csrf
            <div class="hx-grid-2">
                <div class="hx-form-group"><label class="hx-label">Nombre</label><input type="text" name="nombre_medicamento" class="hx-input" required></div>
                <div class="hx-form-group"><label class="hx-label">Sustancia Activa</label><input type="text" name="sustancia_activa" class="hx-input" required></div>
            </div>
            <div class="hx-grid-3">
                <div class="hx-form-group"><label class="hx-label">Costo</label><input type="number" step="0.01" name="costo_aprox" class="hx-input" required></div>
                <div class="hx-form-group"><label class="hx-label">Stock Inicial</label><input type="number" name="stock" class="hx-input" required></div>
                <div class="hx-form-group"><label class="hx-label">Lote</label><input type="text" name="lote" class="hx-input" required></div>
            </div>
            <div class="hx-form-group"><label class="hx-label">Fecha Caducidad</label><input type="date" name="expiry_date" class="hx-input" required></div>
            <button type="submit" class="hx-btn hx-btn-primary"><i class="fas fa-save"></i> Agregar al Catálogo</button>
        </form>
    </div>

    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-list" style="color:var(--hx-accent)"></i> Inventario Actual</div></div>
        <div class="hx-table-wrapper"><table class="hx-table"><thead><tr><th>Medicamento</th><th>Lote</th><th>Caducidad</th><th>Stock</th></tr></thead><tbody>
            @foreach($stock as $s)
            <tr style="{{ $s->stock < 50 ? 'background:var(--hx-warning-bg);' : '' }} {{ $s->expiry_date < now() ? 'background:var(--hx-danger-bg); color:var(--hx-danger);' : '' }}">
                <td><strong>{{ $s->nombre_medicamento }}</strong></td>
                <td>{{ $s->lote }}</td>
                <td>{{ $s->expiry_date ? \Carbon\Carbon::parse($s->expiry_date)->format('M Y') : 'N/A' }}</td>
                <td><strong>{{ $s->stock }}</strong></td>
            </tr>
            @endforeach
        </tbody></table></div>
    </div>
</div>
@endsection
