@extends('layouts.medico')
@section('title', 'Laboratorio') @section('role_title', 'Laboratorio Clínico')
@section('sidebar_nav')
    <a href="/laboratorio/dashboard" class="hx-nav-item active"><i class="fas fa-flask"></i> Módulo Lab</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Laboratorio Clínico <span class="hx-badge hx-badge-orange">{{ $pending->count() }} Pendientes</span></h1>

<div class="hx-grid-2">
    <!-- FORMULARIOS -->
    <div>
        <div class="hx-card">
            <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-plus-circle" style="color:var(--hx-accent)"></i> Solicitar Estudio</div></div>
            <form action="/laboratorio/solicitar" method="POST">@csrf
                <div class="hx-form-group"><label class="hx-label">Paciente</label><select name="patient_id" class="hx-select" required>@foreach($patients as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
                <div class="hx-form-group"><label class="hx-label">Tipo de Estudio / Perfil</label>
                    <select name="study_name" class="hx-select" required>
                        <option value="Biometría Hemática">Biometría Hemática</option>
                        <option value="Química Sanguínea">Química Sanguínea</option>
                        <option value="Examen General de Orina">Examen General de Orina</option>
                        <option value="Coproparasitoscópico">Coproparasitoscópico</option>
                        <option value="Perfil Hepático">Perfil Hepático</option>
                    </select>
                </div>
                <div class="hx-form-group"><label class="hx-label">Observaciones</label><textarea name="observations" class="hx-textarea" rows="2" placeholder="Ayuno, tipo de muestra..."></textarea></div>
                <button type="submit" class="hx-btn hx-btn-primary"><i class="fas fa-save"></i> Guardar Solicitud</button>
            </form>
        </div>

        <div class="hx-card" style="border:2px solid var(--hx-success);">
            <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-file-prescription" style="color:var(--hx-success)"></i> Enviar Receta a Farmacia</div></div>
            <p style="font-size:0.85rem; color:var(--hx-text-muted); margin-bottom:1rem;">Genera una receta automática (Preparación para estudio) y mándala a surtir.</p>
            <form action="/laboratorio/receta" method="POST">@csrf
                <div class="hx-form-group"><label class="hx-label">Paciente</label><select name="patient_id" class="hx-select" required>@foreach($patients as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
                <div class="hx-form-group"><label class="hx-label">Medicamento Preparación</label><input type="text" name="medicamento" class="hx-input" required placeholder="Ej: Polyethylene Glycol 1L"></div>
                <div class="hx-form-group"><label class="hx-label">Indicaciones</label><input type="text" name="dosis" class="hx-input" required placeholder="Ej: Tomar 12hrs antes del estudio"></div>
                <button type="submit" class="hx-btn hx-btn-accent"><i class="fas fa-paper-plane"></i> Enviar a Farmacia</button>
            </form>
        </div>
    </div>

    <!-- LISTA DE ESTUDIOS -->
    <div>
        <div class="hx-card">
            <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-hourglass-half" style="color:var(--hx-warning)"></i> Estudios Pendientes</div></div>
            @foreach($pending as $s)
            <div style="border:1px solid var(--hx-border); padding:1rem; border-radius:8px; margin-bottom:1rem;">
                <div style="display:flex; justify-content:space-between; margin-bottom:0.5rem;">
                    <strong>Pcte #{{ $s->patient_id }} - {{ $s->study_name }}</strong>
                    <button onclick="printDiv('study-{{ $s->id }}')" class="hx-btn hx-btn-ghost hx-btn-sm"><i class="fas fa-print"></i> Imprimir</button>
                </div>
                <p style="font-size:0.85rem; color:var(--hx-text-muted)">Obs: {{ $s->observations ?? 'N/A' }}</p>
                
                <div id="study-{{ $s->id }}" style="display:none; padding:2rem; font-family:Arial;">
                    <h2>HEALTHNXS - Solicitud de Laboratorio</h2><hr>
                    <p>Paciente: #{{ $s->patient_id }}</p><p>Estudio: {{ $s->study_name }}</p><p>Fecha: {{ $s->created_at->format('d M Y') }}</p>
                </div>

                <form action="/laboratorio/resultado/{{ $s->id }}" method="POST" style="margin-top:0.5rem;">@csrf 
                    <textarea name="results" class="hx-textarea" rows="2" required placeholder="Escribir resultados del laboratorio..."></textarea>
                    <div style="margin-top:0.5rem; display:flex; gap:0.5rem;">
                        <button type="submit" class="hx-btn hx-btn-primary hx-btn-sm"><i class="fas fa-upload"></i> Subir Resultado</button>
                        <form action="/laboratorio/no-elaborado/{{ $s->id }}" method="POST">@csrf <button type="submit" class="hx-btn hx-btn-danger hx-btn-sm">No Elaborado</button></form>
                    </div>
                </form>
            </div>
            @endforeach
        </div>

        <div class="hx-card">
            <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-check-circle" style="color:var(--hx-success)"></i> Resultados Recientes</div></div>
            <ul style="list-style:none; font-size:0.85rem;">@foreach($done as $d)<li style="border-bottom:1px solid var(--hx-border); padding:0.5rem 0;">Pcte #{{ $d->patient_id }} - {{ $d->study_name }} <span class="hx-badge hx-badge-success">Hecho</span></li>@endforeach</ul>
        </div>
    </div>
</div>

<script>
function printDiv(id) {
    var printContents = document.getElementById(id).innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload(); // Recargar para restaurar eventos
}
</script>
@endsection
