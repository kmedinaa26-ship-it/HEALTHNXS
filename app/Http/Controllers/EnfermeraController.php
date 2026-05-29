<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\VitalSign;
use App\Models\Indication;

class EnfermeraController extends Controller {
    public function dashboard() { return view('profiles.enfermera.dashboard'); }
    
    public function vitalsView() {
        $patients = Patient::where('status', 'hospitalized')->get();
        if($patients->isEmpty()) { $patients = Patient::all(); } // Si no hay hospitalizados, mostrar todos para prueba
        $vitals = VitalSign::with('patient')->latest()->take(15)->get();
        return view('profiles.enfermera.signos', compact('patients', 'vitals'));
    }

    public function saveVitals(Request $request) {
        VitalSign::create($request->validate(['patient_id'=>'required', 'temperature'=>'nullable|numeric', 'heart_rate'=>'nullable|integer', 'blood_pressure'=>'nullable', 'height'=>'nullable|numeric', 'weight'=>'nullable|numeric', 'notes'=>'nullable']) + ['staff_id' => 6]);
        return redirect('/enfermera/signos')->with('success', 'Signos vitales registrados.');
    }

    public function tasksView() {
        $tasks = Indication::where('to_medico_id', 6)->where('read', false)->get();
        return view('profiles.enfermera.tareas', compact('tasks'));
    }

    public function completeTask($id) {
        Indication::findOrFail($id)->update(['read' => true]);
        return redirect('/enfermera/tareas')->with('success', 'Tarea completada.');
    }
}
