<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Bed;
use App\Models\VitalSign;

class MedicoCController extends Controller {
    public function dashboard() {
        $beds = Bed::with('patient')->where('status', 'occupied')->orderBy('room_number')->get();
        $patients = Patient::where('status', 'hospitalized')->get();
        $vitals = VitalSign::where('staff_id', 4)->latest()->take(5)->get();
        
        return view('profiles.medico-c.dashboard', compact('beds', 'patients', 'vitals'));
    }

    public function saveVitals(Request $request) {
        VitalSign::create($request->validate([
            'patient_id' => 'required', 'temperature' => 'nullable|numeric', 
            'heart_rate' => 'nullable|integer', 'blood_pressure' => 'nullable', 'notes' => 'nullable'
        ]) + ['staff_id' => 4]);
        return back()->with('success', 'Signos vitales registrados correctamente.');
    }

    public function suggestPrescription(Request $request) {
        Prescription::create($request->validate([
            'patient_id' => 'required', 'medicamento' => 'required', 'dosis' => 'required'
        ]) + ['medico_c_id' => 4, 'status' => 'suggested', 'in_cuadro_basico' => false, 'ia_notes' => 'Pendiente revisión IA']);
        return back()->with('success', 'Sugerencia de receta enviada al Médico General (B).');
    }
}
