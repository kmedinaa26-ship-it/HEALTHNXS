@extends('layouts.medico') @section('title', 'Kardex') @section('role_title', 'Farmacia Central')
@section('sidebar_nav')
    <a href="/farmacia/dashboard" class="hx-nav-item"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="/farmacia/catalogo" class="hx-nav-item"><i class="fas fa-pills"></i> Catálogo</a>
    <a href="/farmacia/entradas" class="hx-nav-item"><i class="fas fa-truck-loading"></i> Entradas</a>
    <a href="/farmacia/surtir" class="hx-nav-item"><i class="fas fa-file-prescription"></i> Surtir</a>
    <a href="/farmacia/kardex" class="hx-nav-item active"><i class="fas fa-history"></i> Kardex</a>
    <a href="/farmacia/proveedores" class="hx-nav-item"><i class="fas fa-building"></i> Proveedores</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Kardex de Movimientos</h1>
<div class="hx-card">
    <div class="hx-table-wrapper"><table class="hx-table"><thead><tr><th>Fecha</th><th>Tipo</th><th>Medicamento</th><th>Cant</th><th>Ref</th></tr></thead><tbody>
        @foreach($kardex as $k)
        <tr>
            <td>{{ $k->created_at->format('d M H:i') }}</td>
            <td><span class="hx-badge {{ $k->type == 'entrada' ? 'hx-badge-success' : 'hx-badge-red' }}">{{ $k->type }}</span></td>
            <td>{{ $k->medicine->nombre_medicamento ?? 'N/A' }}</td>
            <td>{{ $k->quantity }}</td>
            <td style="font-size:0.8rem; color:var(--hx-text-muted)">{{ $k->reference }}</td>
        </tr>
        @endforeach
    </tbody></table></div>
    <div style="margin-top:1rem">{{ $kardex->links() }}</div>
</div>
@endsection
