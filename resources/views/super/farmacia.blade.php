@extends('layouts.medico')
@section('title', 'Control Maestro de Farmacia')
@section('role_title', 'Centro de Operaciones')
@section('nav_farmacia', 'active')

@section('content')
<h1 class="hx-page-title">Control de Inventario Farmacéutico</h1>
<p class="hx-page-subtitle">Stock en tiempo real, dispensación, puntos de reorden y caducidad inteligente.</p>

@if(session('success'))<div class="hx-alert hx-alert-success"><i data-lucide="check-circle" style="width:16px;height:16px;"></i><span>{{ session('success') }}</span></div>@endif
@if(session('error'))<div class="hx-alert hx-alert-danger"><i data-lucide="alert-triangle" style="width:16px;height:16px;"></i><span>{{ session('error') }}</span></div>@endif

<div class="hx-grid-4" style="margin-bottom:1.5rem;">
    <div class="hx-stat-card brand"><div class="hx-stat-label">Total Items</div><div class="hx-stat-value">{{ $totalItems }}</div></div>
    <div class="hx-stat-card danger"><div class="hx-stat-label">Stock Crítico</div><div class="hx-stat-value">{{ $criticos }}</div></div>
    <div class="hx-stat-card orange"><div class="hx-stat-label">Por Caducar (60d)</div><div class="hx-stat-value">{{ $porCaducar }}</div></div>
    <div class="hx-stat-card">
        <div class="hx-stat-label">Agregar Insumo</div>
        <button class="hx-btn hx-btn-brand hx-btn-sm" onclick="document.getElementById('modalPharma').style.display='flex'" style="margin-top:0.5rem;"><i data-lucide="plus"></i> Nuevo</button>
    </div>
</div>

<!-- DISPENSAR RÁPIDO -->
<div class="hx-card" style="margin-bottom:1.5rem;">
    <div class="hx-card-body" style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap;">
        <form action="/farmacia/dispense" method="POST" style="display:flex;gap:0.5rem;flex:1;min-width:300px;">
            @csrf
            <select name="item_id" class="hx-input" required style="max-width:250px;">
                <option value="" disabled selected>Seleccionar medicamento...</option>
                @foreach($medicamentos as $m)<option value="{{ $m->id }}">{{ $m->name }} (Stock: {{ $m->stock }})</option>@endforeach
            </select>
            <input type="number" name="quantity" class="hx-input" placeholder="Cantidad" style="width:100px;" required min="1">
            <button type="submit" class="hx-btn hx-btn-brand"><i data-lucide="pill"></i> Dispensar</button>
        </form>
    </div>
</div>

<div class="hx-grid-2">
    <!-- MEDICAMENTOS -->
    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i data-lucide="pill" style="color:var(--hx-brand);"></i> Medicamentos</div></div>
        <div class="hx-table-wrapper">
            <table class="hx-table">
                <thead><tr><th>Nombre</th><th>Stock / Mín</th><th>Caducidad</th><th>Acciones</th></tr></thead>
                <tbody>
                    @foreach($medicamentos as $m)
                    <tr style="{{ $m->stock <= $m->min_stock ? 'background:var(--hx-danger-bg);' : '' }}">
                        <td><strong>{{ $m->name }}</strong><br><span style="font-size:0.7rem;color:var(--hx-text-muted);">Activo: {{ $m->active_ingredient }}</span></td>
                        <td>
                            <span style="font-weight:700;{{ $m->stock <= $m->min_stock ? 'color:var(--hx-danger);' : '' }}">{{ $m->stock }}</span> / {{ $m->min_stock }}
                        </td>
                        <td style="font-size:0.8rem;">{{ $m->expiry_date ? \Carbon\Carbon::parse($m->expiry_date)->format('d M Y') : 'N/A' }}</td>
                        <td style="display:flex;gap:0.25rem;">
                            <button onclick="openEditPharma({{ $m->id }}, '{{ $m->name }}', '{{ $m->type }}', {{ $m->stock }}, {{ $m->min_stock }}, '{{ $m->expiry_date }}', '{{ $m->active_ingredient }}', '{{ $m->lote }}', '{{ $m->cost }}')" class="hx-btn hx-btn-ghost hx-btn-sm"><i data-lucide="pencil"></i></button>
                            <a href="/farmacia/delete/{{ $m->id }}" class="hx-btn hx-btn-danger hx-btn-sm" onclick="return confirm('¿Eliminar?')"><i data-lucide="trash-2"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- INSUMOS -->
    <div class="hx-card">
        <div class="hx-card-header"><div class="hx-card-title"><i data-lucide="syringe" style="color:var(--hx-accent);"></i> Insumos y Equipo</div></div>
        <div class="hx-table-wrapper">
            <table class="hx-table">
                <thead><tr><th>Nombre</th><th>Stock / Mín</th><th>Lote</th><th>Acciones</th></tr></thead>
                <tbody>
                    @foreach($insumos as $i)
                    <tr style="{{ $i->stock <= $i->min_stock ? 'background:var(--hx-danger-bg);' : '' }}">
                        <td><strong>{{ $i->name }}</strong></td>
                        <td><span style="font-weight:700;{{ $i->stock <= $i->min_stock ? 'color:var(--hx-danger);' : '' }}">{{ $i->stock }}</span> / {{ $i->min_stock }}</td>
                        <td>{{ $i->lote ?? 'N/A' }}</td>
                        <td style="display:flex;gap:0.25rem;">
                            <button onclick="openEditPharma({{ $i->id }}, '{{ $i->name }}', '{{ $i->type }}', {{ $i->stock }}, {{ $i->min_stock }}, '{{ $i->expiry_date }}', '{{ $i->active_ingredient }}', '{{ $i->lote }}', '{{ $i->cost }}')" class="hx-btn hx-btn-ghost hx-btn-sm"><i data-lucide="pencil"></i></button>
                            <a href="/farmacia/delete/{{ $i->id }}" class="hx-btn hx-btn-danger hx-btn-sm" onclick="return confirm('¿Eliminar?')"><i data-lucide="trash-2"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL AGREGAR ITEM -->
<div id="modalPharma" class="hx-modal-bg" style="display:none;">
    <div class="hx-modal">
        <div class="hx-modal-header"><div class="hx-card-title">💊 Agregar al Inventario</div><button class="hx-btn hx-btn-ghost hx-btn-sm" onclick="document.getElementById('modalPharma').style.display='none'"><i data-lucide="x"></i></button></div>
        <div class="hx-modal-body">
            <form action="/farmacia/store" method="POST">@csrf
                <div class="hx-grid-2">
                    <div class="hx-form-group"><label class="hx-label">Nombre</label><input type="text" name="name" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Tipo</label><select name="type" class="hx-input"><option value="medicamento">Medicamento</option><option value="insumo">Insumo</option><option value="equipo">Equipo</option></select></div>
                    <div class="hx-form-group"><label class="hx-label">Principio Activo</label><input type="text" name="active_ingredient" class="hx-input" placeholder="Para sustitución IA"></div>
                    <div class="hx-form-group"><label class="hx-label">Lote</label><input type="text" name="lote" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Stock Inicial</label><input type="number" name="stock" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Stock Mínimo (Alerta)</label><input type="number" name="min_stock" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Fecha Caducidad</label><input type="date" name="expiry_date" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Costo Unitario</label><input type="number" step="0.01" name="cost" class="hx-input"></div>
                </div>
                <button type="submit" class="hx-btn hx-btn-brand" style="width:100%;justify-content:center;margin-top:1rem;">Guardar en Inventario</button>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDITAR ITEM -->
<div id="modalEditPh" class="hx-modal-bg" style="display:none;">
    <div class="hx-modal">
        <div class="hx-modal-header"><div class="hx-card-title">✏️ Editar Insumo/Medicamento</div><button class="hx-btn hx-btn-ghost hx-btn-sm" onclick="document.getElementById('modalEditPh').style.display='none'"><i data-lucide="x"></i></button></div>
        <div class="hx-modal-body">
            <form id="formEditPh" action="" method="POST">@csrf
                <div class="hx-grid-2">
                    <div class="hx-form-group"><label class="hx-label">Nombre</label><input type="text" id="ph_name" name="name" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Tipo</label><select id="ph_type" name="type" class="hx-input"><option value="medicamento">Medicamento</option><option value="insumo">Insumo</option></select></div>
                    <div class="hx-form-group"><label class="hx-label">Principio Activo</label><input type="text" id="ph_active" name="active_ingredient" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Lote</label><input type="text" id="ph_lote" name="lote" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Stock Actual</label><input type="number" id="ph_stock" name="stock" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Stock Mínimo</label><input type="number" id="ph_min" name="min_stock" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Caducidad</label><input type="date" id="ph_exp" name="expiry_date" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Costo</label><input type="number" step="0.01" id="ph_cost" name="cost" class="hx-input"></div>
                </div>
                <button type="submit" class="hx-btn hx-btn-brand" style="width:100%;justify-content:center;margin-top:1rem;">Actualizar</button>
            </form>
        </div>
    </div>
</div>

<script>
function openEditPharma(id, name, type, stock, min, exp, active, lote, cost) {
    document.getElementById('formEditPh').action = '/farmacia/update/' + id;
    document.getElementById('ph_name').value = name;
    document.getElementById('ph_type').value = type;
    document.getElementById('ph_active').value = active;
    document.getElementById('ph_lote').value = lote;
    document.getElementById('ph_stock').value = stock;
    document.getElementById('ph_min').value = min;
    document.getElementById('ph_exp').value = exp;
    document.getElementById('ph_cost').value = cost;
    document.getElementById('modalEditPh').style.display = 'flex';
}
</script>
@endsection
