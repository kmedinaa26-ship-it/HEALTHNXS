@extends('layouts.medico')
@section('title', 'Validación de Personal')
@section('role_title', 'Centro de Seguridad')
@section('nav_personal', 'active')

@section('content')
<h1 class="hx-page-title">Flujo de Validación Médica y Operativa</h1>
<p class="hx-page-subtitle">CRUD completo, validación de identidad y asignación de roles.</p>

@if(session('success'))<div class="hx-alert hx-alert-success"><i data-lucide="check-circle" style="width:16px;height:16px;"></i><span>{{ session('success') }}</span></div>@endif

<div class="hx-card">
    <div class="hx-card-header">
        <div class="hx-card-title"><i data-lucide="users" style="color:var(--hx-brand);"></i> Personal Registrado</div>
        <button class="hx-btn hx-btn-brand" onclick="document.getElementById('modalAdd').style.display='flex'"><i data-lucide="plus"></i> Registrar Nuevo</button>
    </div>
    <div class="hx-table-wrapper">
        <table class="hx-table">
            <thead><tr><th>Nombre</th><th>Rol / Depto</th><th>Cédula / CURP</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                @foreach($staff as $s)
                <tr>
                    <td><strong>{{ $s->name }}</strong><br><span style="font-size:0.7rem;color:var(--hx-text-muted);">{{ $s->university ?? 'N/A' }}</span></td>
                    <td>
                        @if($s->assigned_department)
                            <span class="hx-badge hx-badge-brand">{{ $s->assigned_department }}</span>
                        @else
                            <span style="font-size:0.8rem;color:var(--hx-text-muted);">Sin asignar</span>
                        @endif
                    </td>
                    <td><span style="font-size:0.8rem;">{{ $s->cedula_profesional ?? '❌' }}</span><br><span style="font-size:0.7rem;color:var(--hx-text-muted);">{{ $s->curp ?? '❌' }}</span></td>
                    <td>
                        @if($s->status == 'validated') <span class="hx-badge hx-badge-success">🟢 Validado</span>
                        @elseif($s->status == 'rejected') <span class="hx-badge hx-badge-danger">🔴 Rechazado</span>
                        @else <span class="hx-badge hx-badge-warning">🟡 Pendiente</span> @endif
                    </td>
                    <td style="display:flex;gap:0.25rem;flex-wrap:wrap;">
                        @if($s->status != 'validated')
                        <form action="/personal/verify/{{ $s->id }}" method="POST">@csrf <input type="text" name="cedula_profesional" placeholder="Cédula" class="hx-input" style="width:100px;padding:0.3rem;display:inline-block;" required><button type="submit" class="hx-btn hx-btn-success hx-btn-sm"><i data-lucide="shield-check"></i></button></form>
                        @endif
                        
                        <form action="/personal/assign-department/{{ $s->id }}" method="POST">@csrf 
                            <select name="assigned_department" class="hx-input" style="width:120px;padding:0.3rem;display:inline-block;" required>
                                <option value="" disabled selected>Depto...</option>
                                <option value="Médico A">Médico A</option>
                                <option value="Médico B">Médico B</option>
                                <option value="UCI">UCI</option>
                                <option value="Urgencias">Urgencias</option>
                                <option value="Farmacia">Farmacia</option>
                                <option value="Recepcionista">Recepcionista</option>
                                <option value="Finanzas">Finanzas</option>
                            </select>
                            <button type="submit" class="hx-btn hx-btn-ghost hx-btn-sm"><i data-lucide="building"></i></button>
                        </form>

                        <button onclick="openEditStaff({{ $s->id }}, '{{ $s->name }}', '{{ $s->specialty }}', '{{ $s->curp }}', '{{ $s->rfc }}', '{{ $s->university }}', '{{ $s->experience_years }}')" class="hx-btn hx-btn-ghost hx-btn-sm"><i data-lucide="pencil"></i></button>
                        <a href="/personal/delete/{{ $s->id }}" class="hx-btn hx-btn-danger hx-btn-sm" onclick="return confirm('¿Eliminar?')"><i data-lucide="trash-2"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL REGISTRAR -->
<div id="modalAdd" class="hx-modal-bg" style="display:none;">
    <div class="hx-modal">
        <div class="hx-modal-header"><div class="hx-card-title">📄 Registro Inicial</div><button class="hx-btn hx-btn-ghost hx-btn-sm" onclick="this.style.display='none';this.closest('.hx-modal-bg').style.display='none'"><i data-lucide="x"></i></button></div>
        <div class="hx-modal-body">
            <form action="/personal/store" method="POST">@csrf
                <div class="hx-grid-2">
                    <div class="hx-form-group"><label class="hx-label">Nombre Completo</label><input type="text" name="name" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Especialidad / Área</label><input type="text" name="specialty" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Cédula Profesional</label><input type="text" name="cedula_profesional" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">CURP</label><input type="text" name="curp" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">RFC</label><input type="text" name="rfc" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Universidad</label><input type="text" name="university" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Años Experiencia</label><input type="number" name="experience_years" class="hx-input"></div>
                </div>
                <button type="submit" class="hx-btn hx-btn-brand" style="width:100%;justify-content:center;margin-top:1rem;">Registrar</button>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDITAR -->
<div id="modalEdit" class="hx-modal-bg" style="display:none;">
    <div class="hx-modal">
        <div class="hx-modal-header"><div class="hx-card-title">✏️ Editar Personal</div><button class="hx-btn hx-btn-ghost hx-btn-sm" onclick="document.getElementById('modalEdit').style.display='none'"><i data-lucide="x"></i></button></div>
        <div class="hx-modal-body">
            <form id="formEditStaff" action="" method="POST">@csrf @method('POST')
                <input type="hidden" name="_method" value="POST">
                <div class="hx-grid-2">
                    <div class="hx-form-group"><label class="hx-label">Nombre</label><input type="text" id="edit_name" name="name" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Especialidad</label><input type="text" id="edit_specialty" name="specialty" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">CURP</label><input type="text" id="edit_curp" name="curp" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">RFC</label><input type="text" id="edit_rfc" name="rfc" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Universidad</label><input type="text" id="edit_university" name="university" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Años Experiencia</label><input type="number" id="edit_exp" name="experience_years" class="hx-input"></div>
                </div>
                <button type="submit" class="hx-btn hx-btn-brand" style="width:100%;justify-content:center;margin-top:1rem;">Guardar Cambios</button>
            </form>
        </div>
    </div>
</div>

<script>
function openEditStaff(id, name, spec, curp, rfc, uni, exp) {
    document.getElementById('formEditStaff').action = '/personal/update/' + id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_specialty').value = spec;
    document.getElementById('edit_curp').value = curp;
    document.getElementById('edit_rfc').value = rfc;
    document.getElementById('edit_university').value = uni;
    document.getElementById('edit_exp').value = exp;
    document.getElementById('modalEdit').style.display = 'flex';
}
</script>
@endsection
