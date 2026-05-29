<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login | HEALTHNXS</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>*{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',sans-serif}body{background:url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=2053&auto=format&fit=crop') no-repeat center center fixed;background-size:cover;height:100vh;display:flex;align-items:center;justify-content:center}
.overlay{position:absolute;top:0;left:0;width:100%;height:100%;background:linear-gradient(135deg, rgba(30,26,23,0.85), rgba(240,90,78,0.4));z-index:0}
.container{position:relative;z-index:1;display:flex;width:900px;background:rgba(255,255,255,0.95);border-radius:20px;box-shadow:0 20px 50px rgba(0,0,0,0.3);overflow:hidden}
.left{background:#F05A4E;color:white;padding:3rem;width:40%;display:flex;flex-direction:column;justify-content:center}
.left h2{font-size:1.8rem;font-weight:800;margin-bottom:1rem}.left p{font-size:0.9rem;opacity:0.9;margin-bottom:2rem}.left .feature{display:flex;align-items:center;margin-bottom:1rem}.left .feature i{margin-right:0.75rem;font-size:1.2rem}
.right{padding:3rem;width:60%;display:flex;flex-direction:column;justify-content:center}
.logo{display:flex;align-items:center;margin-bottom:2rem}.logo-icon{width:45px;height:45px;background:#F05A4E;color:white;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin-right:0.75rem}.logo-text{font-size:1.5rem;font-weight:800;color:#1E1A17}.logo-text span{color:#F05A4E}
h1{font-size:1.5rem;font-weight:800;color:#1E1A17;margin-bottom:0.5rem}p.subtitle{color:#736860;font-size:0.9rem;margin-bottom:2rem}
.form-group{margin-bottom:1.25rem}label{display:block;font-size:0.82rem;font-weight:700;color:#736860;text-transform:uppercase;margin-bottom:0.375rem}
input{width:100%;padding:0.75rem 1rem;border:1.5px solid #E2E8F0;border-radius:10px;font-size:0.95rem;outline:none;background:#FAFAF8}input:focus{border-color:#F05A4E;box-shadow:0 0 0 3px rgba(240,90,78,0.14)}
button{width:100%;padding:0.85rem;background:#1E1A17;color:white;border:none;border-radius:10px;font-size:1rem;font-weight:700;cursor:pointer;transition:0.2s}button:hover{background:#333}
.links{margin-top:1.5rem;display:flex;justify-content:space-between}a{color:#F57C28;text-decoration:none;font-weight:600;font-size:0.85rem}
.error{background:#FFF1F0;color:#8C1A11;padding:1rem;border-radius:8px;font-size:0.9rem;margin-bottom:1.5rem;border-left:4px solid #C7291C}
</style></head><body>
<div class="overlay"></div>
<div class="container">
    <div class="left">
        <h2>Bienvenido al Centro Médico</h2>
        <p>Gestión hospitalaria integral, segura y en tiempo real.</p>
        <div class="feature"><i class="fas fa-shield-alt"></i> Datos seguros y cifrados</div>
        <div class="feature"><i class="fas fa-heartbeat"></i> Monitoreo en tiempo real</div>
        <div class="feature"><i class="fas fa-chart-line"></i> Analítica predictiva IA</div>
    </div>
    <div class="right">
        <div class="logo"><div class="logo-icon"><i class="fas fa-heartbeat"></i></div><div class="logo-text">HEALTH<span>NXS</span></div></div>
        <h1>Iniciar Sesión</h1><p class="subtitle">Ingresa tus credenciales para acceder al sistema.</p>
        @if($errors->any())<div class="error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>@endif
        <form action="/login" method="POST">@csrf
            <div class="form-group"><label>Correo Electrónico</label><input type="email" name="email" required autofocus></div>
            <div class="form-group"><label>Contraseña</label><input type="password" name="password" required></div>
            <button type="submit"><i class="fas fa-sign-in-alt"></i> Entrar</button>
        </form>
        <div class="links"><a href="/forgot-password">¿Olvidaste tu contraseña?</a></div>
    </div>
</div></body></html>
