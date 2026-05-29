<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\MedicalRecord;
class OftalmologiaController extends Controller {
    public function index() {
        $patients = Patient::all();
        $records = MedicalRecord::where('specialty', 'Oftalmología')->latest()->take(10)->get();
        return view('profiles.oftalmologia.dashboard', compact('patients', 'records'));
    }
    public function store(Request $request) {
        MedicalRecord::create([
            'patient_id' => $request->patient_id,
            'staff_id' => 2, // Dr Pérez
            'specialty' => 'Oftalmología',
            'visit_date' => now(),
            'reason' => $request->reason,
            'physical_exploration' => $request->physical_exploration,
            'diagnosis_cie10' => $request->diagnosis_cie10,
            'diagnosis_desc' => $request->diagnosis_desc,
            'prescription' => $request->prescription,
            'antecedents' => [ 'heredofamiliares' => $request->ant_heredo, 'personales' => $request->ant_personales, 'oftalmologicos' => $request->ant_oftalmo, 'alergias' => $request->ant_alergias ],
            'specialty_data' => [ 'pio_od' => $request->pio_od, 'pio_oi' => $request->pio_oi, 'av_od' => $request->av_od, 'av_oi' => $request->av_oi, 'refraccion' => $request->refraccion ]
        ]);
        return back()->with('success', 'Nota de evolución oftalmológica guardada.');
    }
}
