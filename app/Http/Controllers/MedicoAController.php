<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Staff;
use App\Models\Prescription;
use App\Models\HospitalFinance;
use App\Models\Referral;

class MedicoAController extends Controller {
    public function dashboard() {
        // Pacientes asignados a mí
        $myPatients = Admission::where('assigned_doctor_id', 1)->where('status', 'admitted')->get();
        // TODOS los pacientes hospitalizados para poder referir
        $admittedPatients = Admission::where('status', 'admitted')->get();
        
        $beds = Bed::with('patient')->get();
        $doctors = Staff::whereIn('role', ['medico_b', 'medico_c'])->get();
        $referrals = Referral::where('to_staff_id', 1)->where('status', 'pending')->get();
        
        return view('profiles.medico-a.dashboard', compact('myPatients', 'admittedPatients', 'beds', 'doctors', 'referrals'));
    }

    public function referPatient(Request $request) {
        Referral::create([
            'patient_id' => $request->patient_id,
            'from_staff_id' => 1, // Médico A
            'to_staff_id' => $request->to_staff_id,
            'reason' => $request->reason,
        ]);
        return back()->with('success', 'Paciente referido exitosamente.');
    }

    public function sendToPharmacy(Request $request) {
        Prescription::create(['patient_id' => $request->patient_id, 'medicamento' => $request->medicamento, 'dosis' => $request->dosis, 'status' => 'signed_a']);
        return back()->with('success', 'Receta enviada a Farmacia.');
    }

    public function generateCharge(Request $request) {
        HospitalFinance::create(['concept' => $request->concept, 'type' => 'ingreso', 'amount' => $request->amount, 'category' => 'servicio', 'status' => 'pending']);
        return back()->with('success', 'Cargo enviado a Cuentas / Finanzas.');
    }
}
