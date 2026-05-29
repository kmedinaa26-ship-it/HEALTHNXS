<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Contraseña | HEALTHNXS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, rgba(30,26,23,0.9), rgba(45,158,106,0.6)), url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0b?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed; }
        .card { background: rgba(255,255,255,0.95); padding: 3rem; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); width: 100%; max-width: 450px; backdrop-filter: blur(10px); }
        .logo { text-align: center; margin-bottom: 2rem; }
        .logo-icon { width: 60px; height: 60px; background: linear-gradient(135deg, #2D9E6A, #059669); border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; color: white; margin-bottom: 1rem; }
        .logo-text { font-size: 1.8rem; font-weight: 800; color: #1E1A17; } .logo-text span { color: #2D9E6A; }
        h1 { font-size: 1.5rem; font-weight: 800; color: #1E1A17; text-align: center; margin-bottom: 0.5rem; }
        p { color: #736860; font-size: 0.9rem; margin-bottom: 2rem; text-align: center; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-size: 0.82rem; font-weight: 700; color: #736860; text-transform: uppercase; margin-bottom: 0.5rem; }
        input { width: 100%; padding: 0.9rem 1rem; border: 1.5px solid #E2E8F0; border-radius: 10px; font-size: 0.95rem; outline: none; background: #FAFAF8; }
        input:focus { border-color: #2D9E6A; box-shadow: 0 0 0 3px rgba(45,158,106,0.1); }
        button { width: 100%; padding: 1rem; background: #2D9E6A; color: white; border: none; border-radius: 10px; font-size: 1rem; font-weight: 700; cursor: pointer; transition: 0.2s; }
        button:hover { background: #238B55; }
        .error { background: #FFF1F0; color: #8C1A11; padding: 1rem; border-radius: 8px; font-size: 0.9rem; margin-bottom: 1.5rem; border-left: 4px solid #C7291C; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">
            <div class="logo-icon"><i class="fas fa-lock-open"></i></div>
            <div class="logo-text">HEALTH<span>NXS</span></div>
        </div>
        <h1>Nueva Contraseña</h1>
        <p>Ingresa y confirma tu nueva contraseña segura.</p>
        
        @if($errors->any())<div class="error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>@endif
        
        <form action="/reset-password" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" value="{{ $email }}" required>
            </div>
            <div class="form-group">
                <label>Nueva Contraseña</label>
                <input type="password" name="password" required placeholder="Mínimo 8 caracteres">
            </div>
            <div class="form-group">
                <label>Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" required>
            </div>
            <button type="submit"><i class="fas fa-save"></i> Restablecer Contraseña</button>
        </form>
    </div>
</body>
</html>
