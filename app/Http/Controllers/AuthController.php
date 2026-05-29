<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use App\Models\User;
use App\Models\AuditLog;

class AuthController extends Controller {
    public function showLoginForm() { return view('auth.login'); }

    public function login(Request $request) {
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            AuditLog::create(['user_email' => $request->email, 'action' => 'login', 'description' => 'Inicio de sesión', 'ip_address' => $request->ip()]);
            $role = auth()->user()->role;
            if ($role === 'A') return redirect('/medico-a/dashboard');
            if ($role === 'B') return redirect('/medico-b/dashboard');
            if ($role === 'C') return redirect('/medico-c/dashboard');
            if ($role === 'Recepcionista') return redirect('/recepcion/dashboard');
            if ($role === 'Enfermera') return redirect('/enfermera/dashboard');
            if ($role === 'Farmacia') return redirect('/farmacia/dashboard');
            if ($role === 'Finanzas') return redirect('/finanzas/dashboard');
            return redirect('/dashboard');
        }
        return back()->withErrors(['email' => 'Credenciales incorrectas']);
    }

    public function logout(Request $request) {
        Auth::logout(); $request->session()->invalidate(); return redirect('/login');
    }

    // --- RECUPERACIÓN POR GMAIL ---
    public function showLinkRequestForm() { return view('auth.forgot-password'); }

    public function sendResetLinkEmail(Request $request) {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($request->only('email'));
        return $status === Password::RESET_LINK_SENT
                    ? back()->with(['status' => __($status)])
                    : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request) { 
        return view('auth.reset-password', ['token' => $request->route('token'), 'email' => $request->email]); 
    }

    public function reset(Request $request) {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill(['password' => Hash::make($password)])->save();
            }
        );
        return $status === Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))
                    : back()->withErrors(['email' => [__($status)]]);
    }
}
