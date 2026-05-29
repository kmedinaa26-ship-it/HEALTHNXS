<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Recuperar | HEALTHNXS</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>*{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',sans-serif}body{background:url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=2053&auto=format&fit=crop') no-repeat center center fixed;background-size:cover;height:100vh;display:flex;align-items:center;justify-content:center}
.overlay{position:absolute;top:0;left:0;width:100%;height:100%;background:linear-gradient(135deg, rgba(30,26,23,0.85), rgba(240,90,78,0.4));z-index:0}
.card{position:relative;z-index:1;background:rgba(255,255,255,0.95);padding:2.5rem;border-radius:20px;box-shadow:0 10px 25px rgba(0,0,0,0.2);width:100%;max-width:420px;text-align:center}
.logo{display:flex;align-items:center;justify-content:center;margin-bottom:2rem}.logo-icon{width:45px;height:45px;background:#F05A4E;color:white;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin-right:0.75rem}.logo-text{font-size:1.5rem;font-weight:800;color:#1E1A17}.logo-text span{color:#F05A4E}
h1{font-size:1.5rem;font-weight:800;color:#1E1A17;margin-bottom:0.5rem}p{color:#736860;font-size:0.9rem;margin-bottom:2rem}
.form-group{margin-bottom:1.5rem;text-align:left}label{display:block;font-size:0.82rem;font-weight:700;color:#736860;text-transform:uppercase;margin-bottom:0.5rem}
input{width:100%;padding:0.9rem 1rem;border:1.5px solid #E2E8F0;border-radius:10px;font-size:0.95rem;outline:none;background:#FAFAF8}input:focus{border-color:#2D9E6A;box-shadow:0 0 0 3px rgba(45,158,106,0.1)}
button{width:100%;padding:1rem;background:#2D9E6A;color:white;border:none;border-radius:10px;font-size:1rem;font-weight:700;cursor:pointer;transition:0.2s}button:hover{background:#238B55}
a{color:#F57C28;text-decoration:none;font-weight:600;font-size:0.9rem;display:block;margin-top:1.5rem}
.error{background:#FFF1F0;color:#8C1A11;padding:1rem;border-radius:8px;font-size:0.9rem;margin-bottom:1.5rem;border-left:4px solid #C7291C;text-align:left}
.success{background:#EBF9F2;color:#065F46;padding:1rem;border-radius:8px;font-size:0.9rem;margin-bottom:1.5rem;border-left:4px solid #2D9E6A;text-align:left}
</style></head><body>
<div class="overlay"></div>
<div class="card">
    <div class="logo"><div class="logo-icon"><i class="fas fa-heartbeat"></i></div><div class="logo-text">HEALTH<span>NXS</span></div></div>
    <h1>¿Olvidaste tu contraseña?</h1>
    <p>Ingresa tu correo y te enviaremos el enlace de restablecimiento vía Gmail.</p>
    @if(session('status'))<div class="success"><i class="fas fa-check-circle"></i> {{ session('status') }}</div>@endif
    @if($errors->any())<div class="error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>@endif
    <form action="/forgot-password" method="POST">@csrf
        <div class="form-group"><label>Correo Electrónico</label><input type="email" name="email" required autofocus></div>
        <button type="submit"><i class="fas fa-paper-plane"></i> Enviar Enlace</button>
    </form>
    <a href="/login"><i class="fas fa-arrow-left"></i> Volver al Inicio de Sesión</a>
</div></body></html>
