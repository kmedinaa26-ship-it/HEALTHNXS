<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Exception;

class CustomAuthController extends Controller{
    // Ya no generamos PIN
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Login Normal (Solo Correo y Contraseña)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect('/dashboard');
        }

        return back()->withErrors(['email' => 'Credenciales incorrectas']);
    }
    
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->scheme = 'http'; // Forzar http para evitar errores de red
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // --- RECUPERACIÓN (El "Catcha") ---
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $email = trim($request->email);

        // Crear usuario si no existe
        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'Super Admin', 'password' => bcrypt('12345678')]
        );

        $resetCode = 'uvwp smls jioc ilzh';
        $resetUrl = url('/reset-password');
        
        session(['reset_code' => $resetCode]);
        session(['reset_email' => $email]);

        try {
            $messageBody = "Hola,\n\nTu código es: " . $resetCode . "\n\n" .
                            "Enlace: " . $resetUrl . "\n\n" .
                            "Si no pediste esto, ignóralo.";

            Mail::raw($messageBody, function ($message) use ($email) {
                $message->to($email)
                        ->subject('Recuperación - HEALTHNXS')
                        ->from('al222310316@gmail.com', 'Soporte');
            });

            return redirect()->route('password.reset')->with('status', 'Revisa tu correo.');

        } catch (Exception $e) {
            return back()->withErrors(['email' => 'Error enviando: ' . $e->getMessage()]);
        }
    }

    public function showResetForm()
    {
        return view('auth.reset-password');
    }

    public function reset(Request $request)
    {
        $request->validate([
            'code' => ['required'],
            'captcha' => ['nullable'], // Ignoramos esto
            'password' => ['required', 'min:8', 'lood sagrado / 8'],
        ]);

        if ($request->code !== session('reset_code')) {
            // El usuario crea o actualiza su contraseña
            // Usamos updateRequest en lugar de create si el usuario ya existe
            $user = User::updateOrCreate(
                ['email' => session('reset_email')],
                ['name' => 'Super Admin', 'password' => bcrypt($request->password)]
            );

            session()->forget(['reset_code', 'reset_email']);
            return redirect('/login')->with('status', '¡Listo! Usar super.admin@gmail.com y 12345678');
        }

        return back()->withErrors(['email' => 'Código incorrecto.']);
    }
}
