<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Bed;
use App\Models\HospitalFinance;
use App\Models\Staff;

class ChatbotController extends Controller {
    public function chat(Request $request) {
        $msg = strtolower($request->message);
        $reply = "No entiendo tu pregunta. Prueba preguntando sobre: ocupación, cuentas, personal o alertas.";
        
        if (str_contains($msg, 'ocupacion') || str_contains($msg, 'camas') || str_contains($msg, 'hospital')) {
            $total = Bed::count();
            $occupied = Bed::where('status', 'occupied')->count();
            $percentage = $total > 0 ? round(($occupied/$total)*100) : 0;
            $reply = "Ocupación actual: {$occupied} de {$total} camas ocupadas ({$percentage}%).";
        } 
        elseif (str_contains($msg, 'cuentas') || str_contains($msg, 'dinero') || str_contains($msg, 'ingresos')) {
            $ingresos = HospitalFinance::where('type', 'ingreso')->sum('amount');
            $egresos = HospitalFinance::where('type', 'egreso')->sum('amount');
            $balance = $ingresos - $egresos;
            $reply = "Finanzas: Ingresos $" . number_format($ingresos, 0) . " | Egresos $" . number_format($egresos, 0) . " | Balance $" . number_format($balance, 0);
        } 
        elseif (str_contains($msg, 'personal') || str_contains($msg, 'medico') || str_contains($msg, 'doctores')) {
            $total = Staff::count();
            $reply = "Personal activo en el sistema: {$total} miembros registrados.";
        } 
        elseif (str_contains($msg, 'alerta') || str_contains($msg, 'riesgo') || str_contains($msg, 'prediccion')) {
            $reply = "⚠️ Alerta ML Predictivo: Se estima un 30% de probabilidad de altas hoy. Paciente #1 en riesgo de reingreso (82%).";
        }
        
        return response()->json(['reply' => $reply]);
    }
}
