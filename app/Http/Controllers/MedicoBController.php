<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Admission;
use App\Models\Referral;
use App\Models\Staff;
use App\Models\Prescription;

class MedicoBController extends Controller {
    public function dashboard() {
        $myPatients = Admission::where('assigned_doctor_id', 2)->where('status', 'admitted')->get();
        $referrals = Referral::where('to_staff_id', 2)->where('status', 'pending')->get();
        $doctorsC = Staff::where('role', 'medico_c')->get();
        $myIndications = Prescription::where('status', 'indicacion')->get();
        $pendingApprovals = Prescription::where('status', 'signed_a')->get(); // Variable faltante
        
        return view('profiles.medico-b.dashboard', compact('myPatients', 'referrals', 'doctorsC', 'myIndications', 'pendingApprovals'));
    }

    public function referPatient(Request $request) {
        Referral::create([
            'patient_id' => $request->patient_id,
            'from_staff_id' => 2, // Médico B
            'to_staff_id' => $request->to_staff_id,
            'reason' => $request->reason,
        ]);
        return back()->with('success', 'Paciente referido a Médico C.');
    }
    
    public function approvePrescription($id) {
        Prescription::findOrFail($id)->update(['status' => 'approved']);
        return back()->with('success', 'Receta aprobada y enviada a Farmacia.');
    }
}
