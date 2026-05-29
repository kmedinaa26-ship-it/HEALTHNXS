@extends('layouts.medico')
@section('title', 'Imagenología') @section('role_title', 'Imagenología')
@section('sidebar_nav')
    <a href="/imagenologia/dashboard" class="hx-nav-item active"><i class="fas fa-x-ray"></i> Módulo Imagen</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Imagenología <span class="hx-badge hx-badge-red">{{ $pending->count() }} Pendientes</span></h1>

<div class="hx-grid-2">
    <!-- FORMULARIOS -->
    <div>
        <div class="hx-card">
            <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-plus-circle" style="color:var(--hx-accent)"></i> Solicitar Estudio de Imagen</div></div>
            <form action="/imagenologia/solicitar" method="POST">@csrf
                <div class="hx-form-group"><label class="hx-label">Paciente</label><select name="patient_id" class="hx-select" required>@foreach($patients as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
                <div class="hx-form-group"><label class="hx-label">Tipo de Estudio</label>
                    <select name="study_name" class="hx-select" required>
                        <option value="Radiografía Tórax PA">Radiografía Tórax PA</option>
                        <option value="Tomografía Axial Cráneo">Tomografía Axial Cráneo</option>
                        <option value="Resonancia Magnética Lumbar">Resonancia Magnética Lumbar</option>
                        <option value="Ultrasonido Abdominal">Ultrasonido Abdominal</option>
                    </select>
                </div>
                <div class="hx-form-group"><label class="hx-label">Observaciones / Contraste</label><textarea name="observations" class="hx-textarea" rows="2" placeholder="Alergias a contraste, región específica..."></textarea></div>
                <button type="submit" class="hx-btn hx-btn-primary"><i class="fas fa-save"></i> Guardar Solicitud</button>
            </form>
        </div>

        <div class="hx-card" style="border:2px solid var(--hx-success);">
            <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-file-prescription" style="color:var(--hx-success)"></i> Enviar Receta a Farmacia</div></div>
            <form action="/imagenologia/receta" method="POST">@csrf
                <div class="hx-form-group"><label class="hx-label">Paciente</label><select name="patient_id" class="hx-select" required>@foreach($patients as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
                <div class="hx-form-group"><label class="hx-label">Medicamento (Sedación/Contraste)</label><input type="text" name="medicamento" class="hx-input" required placeholder="Ej: Midazolam 5mg"></div>
                <div class="hx-form-group"><label class="hx-label">Indicaciones</label><input type="text" name="dosis" class="hx-input" required placeholder="Ej: Administrar IV previo al estudio"></div>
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
                    <button onclick="printDiv('img-{{ $s->id }}')" class="hx-btn hx-btn-ghost hx-btn-sm"><i class="fas fa-print"></i> Imprimir Orden</button>
                </div>
                <p style="font-size:0.85rem; color:var(--hx-text-muted)">Obs: {{ $s->observations ?? 'N/A' }}</p>
                
                <div id="img-{{ $s->id }}" style="display:none; padding:2rem; font-family:Arial;">
                    <h2>HEALTHNXS - Solicitud de Imagenología</h2><hr>
                    <p>Paciente: #{{ $s->patient_id }}</p><p>Estudio: {{ $s->study_name }}</p><p>Fecha: {{ $s->created_at->format('d M Y') }}</p>
                </div>

                <form action="/imagenologia/resultado/{{ $s->id }}" method="POST" style="margin-top:0.5rem;">@csrf 
                    <textarea name="results" class="hx-textarea" rows="2" required placeholder="Diagnóstico por imagen..."></textarea>
                    <div style="margin-top:0.5rem; display:flex; gap:0.5rem;">
                        <button type="submit" class="hx-btn hx-btn-primary hx-btn-sm"><i class="fas fa-upload"></i> Subir Diagnóstico</button>
                        <form action="/imagenologia/no-elaborado/{{ $s->id }}" method="POST">@csrf <button type="submit" class="hx-btn hx-btn-danger hx-btn-sm">No Elaborado</button></form>
                    </div>
                </form>
            </div>
            @endforeach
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
    location.reload();
}
</script>
@endsection
