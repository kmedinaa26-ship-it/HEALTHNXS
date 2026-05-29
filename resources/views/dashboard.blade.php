@extends('layouts.medico')
@section('title', 'Centro de Mando') @section('role_title', 'Super Admin')
@section('sidebar_nav')
    <a href="/dashboard" class="hx-nav-item active"><i class="fas fa-th-large"></i> Inicio</a>
    <a href="/pacientes" class="hx-nav-item"><i class="fas fa-users"></i> Pacientes</a>
    <a href="/camas" class="hx-nav-item"><i class="fas fa-bed"></i> Camas</a>
    <a href="/personal" class="hx-nav-item"><i class="fas fa-id-badge"></i> Personal</a>
    <a href="/aseguradoras" class="hx-nav-item"><i class="fas fa-shield-alt"></i> Aseguradoras</a>
    <a href="/finanzas/dashboard" class="hx-nav-item"><i class="fas fa-coins"></i> Cuentas</a>
@endsection
@section('content')
<h1 style="font-size:1.75rem; font-weight:800; margin-bottom:1.5rem;">Centro de Mando Operativo <span class="hx-badge hx-badge-success">SUPER ADMIN</span></h1>

<div class="hx-grid-3" style="margin-bottom:2rem;">
    <div class="hx-stat-card hx-stat-card-brand">
        <div class="hx-stat-label">Ocupación Hospitalaria</div>
        <div class="hx-stat-value">{{ $percentage }}%</div>
        <p style="font-size:0.8rem; color:white; opacity:0.8;">{{ $occupiedBeds }} de {{ $totalBeds }} camas ocupadas</p>
    </div>
    <div class="hx-stat-card hx-stat-card-orange">
        <div class="hx-stat-label">Ingresos Registrados</div>
        <div class="hx-stat-value">${{ number_format($ingresos, 0) }}</div>
    </div>
    <div class="hx-stat-card">
        <div class="hx-stat-label">Personal Activo</div>
        <div class="hx-stat-value">{{ $staffCount }}</div>
    </div>
</div>

<div class="hx-grid-2">
    <!-- PACIENTES HOSPITALIZADOS -->
    <div class="hx-card">
        <div class="hx-card-header">
            <div class="hx-card-title"><i class="fas fa-procedures" style="color:var(--hx-brand)"></i> Pacientes Hospitalizados</div>
            <a href="/pacientes" class="hx-btn hx-btn-ghost hx-btn-sm">Ver todos</a>
        </div>
        <div class="hx-table-wrapper">
            <table class="hx-table">
                <thead><tr><th>Nombre</th><th>Estado</th><th>Acción</th></tr></thead>
                <tbody>
                    @foreach($patients as $p)
                    <tr>
                        <td><strong>{{ $p->name }}</strong></td>
                        <td><span class="hx-badge hx-badge-orange">Hospitalizado</span></td>
                        <td>
                            <form action="/recepcion/alta/{{ $p->id }}" method="POST" style="display:inline;">
                                @csrf <button type="submit" class="hx-btn hx-btn-danger hx-btn-sm">Dar de Alta</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- CUENTAS POR COBRAR -->
    <div class="hx-card">
        <div class="hx-card-header">
            <div class="hx-card-title"><i class="fas fa-file-invoice-dollar" style="color:var(--hx-accent)"></i> Cuentas por Cobrar</div>
        </div>
        <div class="hx-table-wrapper">
            <table class="hx-table">
                <thead><tr><th>Aseguradora</th><th>Hospitalizados</th><th>Estado</th></tr></thead>
                <tbody>
                    @foreach($insurances as $i)
                    <tr>
                        <td><strong>{{ $i->name }}</strong></td>
                        <td>{{ $patients->count() }}</td>
                        <td><span class="hx-badge hx-badge-orange">Pendiente</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ALERTAS -->
<div class="hx-card" style="margin-top:1.5rem; border-left:4px solid var(--hx-warning);">
    <div class="hx-card-header"><div class="hx-card-title"><i class="fas fa-exclamation-triangle" style="color:var(--hx-warning)"></i> Alertas del Sistema</div></div>
    <p style="font-size:0.9rem; padding:0.5rem 0;"><strong>ML Predictivo:</strong> Probabilidad de alta del 30% hoy. Se recomienda preparar camas en el ala B.</p>
</div>

<!-- CHATBOT FLOTANTE (No afecta el diseño principal) -->
<div style="position: fixed; bottom: 20px; right: 20px; width: 350px; background: white; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); overflow:hidden; z-index:100; border:1px solid var(--hx-border);">
    <div style="background:var(--hx-brand); color:white; padding:1rem; display:flex; justify-content:space-between; align-items:center;">
        <strong><i class="fas fa-robot"></i> HEALTHNXS AI</strong>
        <button onclick="let b=document.getElementById('chat-body'); b.style.display = b.style.display === 'none' ? 'block' : 'none'" style="background:none; border:none; color:white; cursor:pointer; font-size:1.2rem;">_</button>
    </div>
    <div id="chat-body" style="padding:1rem; max-height:300px; overflow-y:auto; background:var(--hx-warm-50);">
        <div style="background:white; padding:0.75rem; border-radius:8px; font-size:0.9rem; border:1px solid var(--hx-border); margin-bottom:0.5rem;">
            Hola, pregunta sobre ocupación, cuentas, personal o alertas.
        </div>
        <div id="chat-messages"></div>
    </div>
    <div style="display:flex; border-top:1px solid var(--hx-border);">
        <input type="text" id="chat-input" class="hx-input" placeholder="Escribe..." style="border:none; border-radius:0; font-size:0.9rem;" onkeypress="if(event.key==='Enter')sendChat()">
        <button onclick="sendChat()" style="background:var(--hx-accent); color:white; border:none; padding:0 1rem; cursor:pointer; font-weight:700;">Enviar</button>
    </div>
</div>

<script>
function sendChat() {
    const input = document.getElementById('chat-input'); 
    const msg = input.value.trim(); 
    if(!msg) return;
    
    const msgDiv = document.getElementById('chat-messages');
    msgDiv.innerHTML += `<div style="background:var(--hx-red-50); padding:0.75rem; border-radius:8px; margin-bottom:0.5rem; font-size:0.9rem; text-align:right; border:1px solid var(--hx-red-200);"><strong>Tú:</strong> ${msg}</div>`;
    input.value = '';
    
    fetch('/chatbot', {
        method: 'POST', 
        headers: { 
            'Content-Type': 'application/json', 
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 
            'Accept': 'application/json' 
        }, 
        body: JSON.stringify({ message: msg }) 
    })
    .then(res => res.json())
    .then(data => { 
        msgDiv.innerHTML += `<div style="background:white; padding:0.75rem; border-radius:8px; margin-bottom:0.5rem; font-size:0.9rem; border:1px solid var(--hx-border);"><strong>AI:</strong> ${data.reply}</div>`; 
        document.getElementById('chat-body').scrollTop = 9999; 
    })
    .catch(err => { 
        msgDiv.innerHTML += `<div style="background:#FEE2E2; padding:0.75rem; border-radius:8px; margin-bottom:0.5rem; font-size:0.9rem;">Error de conexión.</div>`; 
    });
}
</script>
@endsection
