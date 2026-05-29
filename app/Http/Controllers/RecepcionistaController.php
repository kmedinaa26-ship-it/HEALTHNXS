<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Bed;
use App\Models\Staff;
use App\Models\Admission;
use App\Models\WaitingRoom;
use Carbon\Carbon;

class RecepcionistaController extends Controller {
    public function dashboard() {
        $admittedCount = Patient::where('status', 'hospitalized')->count();
        $freeBeds = Bed::where('status', 'free')->count();
        return view('profiles.recepcionista.dashboard', compact('admittedCount', 'freeBeds'));
    }
    
    public function admitView() {
        $patients = Patient::all(); 
        $beds = Bed::where('status', 'free')->get(); 
        $doctors = Staff::whereIn('level', ['A', 'B'])->get();
        return view('profiles.recepcionista.admitir', compact('patients', 'beds', 'doctors'));
    }
    
    public function admitPatient(Request $request) {
        Admission::create($request->validate(['patient_id'=>'required', 'bed_id'=>'nullable', 'assigned_doctor_id'=>'required', 'reason'=>'required']) + ['staff_id' => 5, 'status' => 'admitted']);
        if($request->bed_id) { Bed::find($request->bed_id)->update(['status' => 'occupied', 'patient_id' => $request->patient_id]); Patient::find($request->patient_id)->update(['status' => 'hospitalized', 'bed_id' => $request->bed_id]); }
        return redirect('/recepcion/admitir')->with('success', 'Paciente admitido y asignado.');
    }
    
    public function dischargeView() {
        $admissions = Admission::with('patient', 'bed', 'doctor')->where('status', 'admitted')->latest()->get();
        return view('profiles.recepcionista.altas', compact('admissions'));
    }
    
    public function dischargePatient($id) {
        $patient = Patient::findOrFail($id);
        if($patient->bed_id) { Bed::find($patient->bed_id)->update(['status' => 'free', 'patient_id' => null]); }
        $patient->update(['status' => 'discharged', 'bed_id' => null]);
        Admission::where('patient_id', $id)->update(['status' => 'discharged']);
        return redirect('/recepcion/altas')->with('success', 'Paciente dado de alta y cama liberada.');
    }

    // --- SALA DE ESPERA ---
    public function waitingRoom() {
        $patients = Patient::all();
        $waitingList = WaitingRoom::with('patient')->where('status', 'waiting')->orderBy('created_at')->get();
        $freeBeds = Bed::where('status', 'free')->count();
        $doctors = Staff::whereIn('level', ['A', 'B'])->get();
        return view('profiles.recepcionista.espera', compact('patients', 'waitingList', 'freeBeds', 'doctors'));
    }

    public function addToWaiting(Request $request) {
        WaitingRoom::create($request->validate(['patient_id'=>'required', 'reason'=>'required']));
        return redirect('/recepcion/espera')->with('success', 'Paciente en Sala de Espera.');
    }

    public function callPatient(Request $request, $id) {
        $waiting = WaitingRoom::findOrFail($id);
        $waiting->update(['status' => 'called']);

        // Asignar automáticamente cama y médico
        $bed = Bed::where('status', 'free')->first();
        $doctor = Staff::whereIn('level', ['A', 'B'])->inRandomOrder()->first();

        if($bed && $doctor) {
            Admission::create(['patient_id' => $waiting->patient_id, 'bed_id' => $bed->id, 'assigned_doctor_id' => $doctor->id, 'staff_id' => 5, 'reason' => $waiting->reason, 'status' => 'admitted']);
            $bed->update(['status' => 'occupied', 'patient_id' => $waiting->patient_id]);
            Patient::find($waiting->patient_id)->update(['status' => 'hospitalized', 'bed_id' => $bed->id]);
            return redirect('/recepcion/espera')->with('success', "Paciente llamado y asignado a Cama {$bed->room_number} con Dr. {$doctor->name}.");
        }
        
        return redirect('/recepcion/espera')->with('error', 'No hay camas o médicos disponibles.');
    }
}
