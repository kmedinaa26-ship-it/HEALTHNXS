@extends('layouts.medico')
@section('title', 'Gestión de Pacientes')
@section('role_title', 'Centro Hospitalario')
@section('nav_pacientes', 'active')

@section('content')
<h1 class="hx-page-title">Módulo de Pacientes</h1>
<p class="hx-page-subtitle">Alta, edición y prevención de duplicados (CURP).</p>

@if(session('success'))<div class="hx-alert hx-alert-success"><i data-lucide="check-circle" style="width:16px;height:16px;"></i><span>{{ session('success') }}</span></div>@endif

<div class="hx-card">
    <div class="hx-card-header">
        <div class="hx-card-title"><i data-lucide="users" style="color:var(--hx-brand);"></i> Pacientes</div>
        <button class="hx-btn hx-btn-brand" onclick="document.getElementById('modalAddP').style.display='flex'"><i data-lucide="plus"></i> Nuevo Paciente</button>
    </div>
    <div class="hx-table-wrapper">
        <table class="hx-table">
            <thead><tr><th>Nombre</th><th>Edad / Género</th><th>Diagnóstico / Alergias</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                @foreach($patients as $p)
                <tr>
                    <td><strong>{{ $p->name }}</strong><br><span style="font-size:0.7rem;color:var(--hx-text-muted);">CURP: {{ $p->curp ?? 'N/A' }}</span></td>
                    <td>{{ $p->age }} / {{ $p->gender }}</td>
                    <td>{{ $p->diagnosis ?? 'Pendiente' }}<br><span style="font-size:0.7rem;color:var(--hx-danger);">{{ $p->allergies ?? '' }}</span></td>
                    <td>
                        @if($p->status == 'critical') <span class="hx-badge hx-badge-danger">🔴 Crítico</span>
                        @elseif($p->status == 'hospitalized') <span class="hx-badge hx-badge-warning">🟡 Hospitalizado</span>
                        @else <span class="hx-badge hx-badge-brand">🔵 Espera</span> @endif
                    </td>
                    <td style="display:flex;gap:0.5rem;">
                        <button onclick="openEditPatient({{ $p->id }}, '{{ $p->name }}', {{ $p->age }}, '{{ $p->gender }}', '{{ $p->curp }}', '{{ $p->diagnosis }}', '{{ $p->allergies }}', '{{ $p->status }}')" class="hx-btn hx-btn-ghost hx-btn-sm"><i data-lucide="pencil"></i></button>
                        <a href="/pacientes/delete/{{ $p->id }}" class="hx-btn hx-btn-danger hx-btn-sm" onclick="return confirm('¿Eliminar?')"><i data-lucide="trash-2"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL REGISTRAR -->
<div id="modalAddP" class="hx-modal-bg" style="display:none;">
    <div class="hx-modal">
        <div class="hx-modal-header"><div class="hx-card-title">🧑‍🤝‍🧑 Nuevo Paciente</div><button class="hx-btn hx-btn-ghost hx-btn-sm" onclick="document.getElementById('modalAddP').style.display='none'"><i data-lucide="x"></i></button></div>
        <div class="hx-modal-body">
            <form action="/pacientes/store" method="POST">@csrf
                <div class="hx-grid-2">
                    <div class="hx-form-group"><label class="hx-label">Nombre</label><input type="text" name="name" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Edad</label><input type="number" name="age" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Género</label><select name="gender" class="hx-input"><option>Masculino</option><option>Femenino</option></select></div>
                    <div class="hx-form-group"><label class="hx-label">CURP (Anti-duplicado)</label><input type="text" name="curp" class="hx-input"></div>
                    <div class="hx-form-group" style="grid-column:span 2;"><label class="hx-label">Diagnóstico</label><input type="text" name="diagnosis" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Alergias</label><input type="text" name="allergies" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Estado</label><select name="status" class="hx-input"><option value="waiting">En Espera</option><option value="critical">Crítico</option></select></div>
                </div>
                <button type="submit" class="hx-btn hx-btn-brand" style="width:100%;justify-content:center;margin-top:1rem;">Registrar</button>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDITAR PACIENTE -->
<div id="modalEditP" class="hx-modal-bg" style="display:none;">
    <div class="hx-modal">
        <div class="hx-modal-header"><div class="hx-card-title">✏️ Editar Paciente</div><button class="hx-btn hx-btn-ghost hx-btn-sm" onclick="document.getElementById('modalEditP').style.display='none'"><i data-lucide="x"></i></button></div>
        <div class="hx-modal-body">
            <form id="formEditP" action="" method="POST">@csrf
                <div class="hx-grid-2">
                    <div class="hx-form-group"><label class="hx-label">Nombre</label><input type="text" id="pedit_name" name="name" class="hx-input" required></div>
                    <div class="hx-form-group"><label class="hx-label">Edad</label><input type="number" id="pedit_age" name="age" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Género</label><select id="pedit_gender" name="gender" class="hx-input"><option>Masculino</option><option>Femenino</option></select></div>
                    <div class="hx-form-group"><label class="hx-label">CURP</label><input type="text" id="pedit_curp" name="curp" class="hx-input"></div>
                    <div class="hx-form-group" style="grid-column:span 2;"><label class="hx-label">Diagnóstico</label><input type="text" id="pedit_diag" name="diagnosis" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Alergias</label><input type="text" id="pedit_aler" name="allergies" class="hx-input"></div>
                    <div class="hx-form-group"><label class="hx-label">Estado</label>
                        <select id="pedit_status" name="status" class="hx-input">
                            <option value="waiting">En Espera</option><option value="critical">Crítico</option><option value="hospitalized">Hospitalizado</option><option value="discharged">Dado de Alta</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="hx-btn hx-btn-brand" style="width:100%;justify-content:center;margin-top:1rem;">Guardar</button>
            </form>
        </div>
    </div>
</div>

<script>
function openEditPatient(id, name, age, gender, curp, diag, aler, status) {
    document.getElementById('formEditP').action = '/pacientes/update/' + id;
    document.getElementById('pedit_name').value = name;
    document.getElementById('pedit_age').value = age;
    document.getElementById('pedit_gender').value = gender;
    document.getElementById('pedit_curp').value = curp;
    document.getElementById('pedit_diag').value = diag;
    document.getElementById('pedit_aler').value = aler;
    document.getElementById('pedit_status').value = status;
    document.getElementById('modalEditP').style.display = 'flex';
}
</script>
@endsection
