<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bed;
use App\Models\Patient;
use App\Models\Insurance;
use App\Models\Staff;
use App\Models\HospitalFinance;
use App\Models\PharmacyInventory;
use App\Services\TrustScoreService;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SuperAdminController extends Controller {
    
    // ==========================================
    // DASHBOARD
    // ==========================================
    public function dashboard() {
        $totalBeds = Bed::count();
        $occupiedBeds = Bed::where('status', 'occupied')->count();
        $percentage = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100) : 0;
        $patients = Patient::where('status', 'hospitalized')->take(5)->get();
        $insurances = Insurance::all();
        $staffCount = Staff::count();
        $ingresos = HospitalFinance::where('type', 'ingreso')->sum('amount');
        $unverifiedDoctors = Staff::where('is_verified', false)->count();
        $highRiskPatients = Patient::where('status', 'critical')->count();

        AuditService::log('dashboard_access', ['message' => 'SuperAdmin ingresó al Dashboard']);

        $securityScore = $staffCount > 0 ? round((Staff::where('is_verified', true)->count() / $staffCount) * 100) : 0;
        $bedScore = $totalBeds > 0 ? round((($totalBeds - $occupiedBeds) / $totalBeds) * 100) : 0;
        $riskIndex = round(($securityScore + $bedScore) / 2);

        $auditLogs = [];
        try {
            $logsCursor = DB::connection('mongodb')->getCollection('audit_logs')->find([], ['sort' => ['timestamp' => -1], 'limit' => 10]);
            foreach ($logsCursor as $doc) { $auditLogs[] = $doc; }
        } catch (\Exception $e) {}

        return view('dashboard', compact('patients', 'totalBeds', 'occupiedBeds', 'percentage', 'insurances', 'staffCount', 'ingresos', 'unverifiedDoctors', 'highRiskPatients', 'riskIndex', 'auditLogs'));
    }

    // ==========================================
    // PERSONAL (CRUD + Nuevos Roles)
    // ==========================================
    public function staffIndex() {
        $staff = Staff::with('user')->get();
        return view('super.personal', compact('staff'));
    }

    public function staffStore(Request $request) {
        // Anti-duplicado por CURP o Cédula
        $request->validate([
            'curp' => 'nullable|unique:staff,curp',
            'cedula_profesional' => 'nullable|unique:staff,cedula_profesional',
        ]);

        Staff::create($request->only('name', 'specialty', 'cedula_profesional', 'curp', 'rfc', 'university', 'experience_years') + ['status' => 'pending', 'is_verified' => false, 'trust_score' => 0]);
        AuditService::log('staff_created', ['name' => $request->name]);
        return back()->with('success', '✅ Personal registrado. Pendiente de validación.');
    }

    public function staffUpdate(Request $request, $id) {
        $staff = Staff::findOrFail($id);
        // Validar únicos ignorando el registro actual
        $request->validate([
            'curp' => ['nullable', Rule::unique('staff')->ignore($id)],
            'cedula_profesional' => ['nullable', Rule::unique('staff')->ignore($id)],
        ]);
        
        $staff->update($request->only('name', 'specialty', 'cedula_profesional', 'curp', 'rfc', 'university', 'experience_years'));
        AuditService::log('staff_updated', ['staff_id' => $id]);
        return back()->with('success', '✅ Datos de personal actualizados.');
    }

    public function verifyStaff(Request $request, $id) {
        $staff = Staff::findOrFail($id);
        if ($request->filled('cedula_profesional')) { $staff->cedula_profesional = $request->cedula_profesional; }
        $staff->trust_score = TrustScoreService::calculateTrust($staff);

        if ($staff->cedula_profesional && TrustScoreService::validateCedula($staff->cedula_profesional)) {
            $staff->is_verified = true; $staff->status = 'validated'; $staff->documents_verified = true;
            $mensaje = "✅ Personal Verificado y Activado.";
            AuditService::log('staff_verified', ['staff_id' => $id]);
        } else {
            $staff->is_verified = false; $staff->status = 'rejected';
            $mensaje = "🚨 ALERTA: Cédula inválida. Rechazado.";
            AuditService::log('staff_validation_failed', ['staff_id' => $id]);
        }
        $staff->save();
        return back()->with('success', $mensaje);
    }

    public function assignDepartment(Request $request, $id) {
        $staff = Staff::findOrFail($id);
        $staff->assigned_department = $request->assigned_department;
        $staff->save();
        AuditService::log('staff_assigned_dept', ['staff_id' => $id, 'dept' => $request->assigned_department]);
        return back()->with('success', '🏢 Departamento asignado.');
    }

    public function staffDelete($id) {
        Staff::findOrFail($id)->delete();
        AuditService::log('staff_deleted', ['staff_id' => $id]);
        return back()->with('success', '🗑️ Personal eliminado.');
    }

    // ==========================================
    // PACIENTES (Anti-duplicados CURP)
    // ==========================================
    public function patientsIndex() {
        $patients = Patient::all();
        return view('super.pacientes', compact('patients'));
    }

    public function patientStore(Request $request) {
        $request->validate(['curp' => 'nullable|unique:patients,curp']);
        Patient::create($request->all());
        AuditService::log('patient_created', ['name' => $request->name]);
        return back()->with('success', '✅ Paciente registrado sin duplicados.');
    }

    public function patientUpdate(Request $request, $id) {
        $patient = Patient::findOrFail($id);
        $request->validate(['curp' => ['nullable', Rule::unique('patients')->ignore($id)]]);
        $patient->update($request->all());
        return back()->with('success', '✅ Paciente actualizado.');
    }

    public function patientDelete($id) {
        Patient::findOrFail($id)->delete();
        return back()->with('success', '🗑️ Paciente eliminado.');
    }

    // ==========================================
    // CAMAS
    // ==========================================
    public function bedsIndex() {
        $beds = Bed::with('patient')->get()->groupBy('zone');
        $allBeds = Bed::all();
        $freeBeds = $allBeds->where('status', 'free')->count();
        $occupiedBeds = $allBeds->where('status', 'occupied')->count();
        $patientsWaiting = Patient::where('status', 'waiting')->orWhere('status', 'critical')->get();
        return view('super.camas', compact('beds', 'freeBeds', 'occupiedBeds', 'patientsWaiting'));
    }

    public function bedStore(Request $request) {
        // Anti-duplicado de código de cama
        $request->validate(['code' => 'unique:beds,code']);
        Bed::create($request->only('code', 'floor', 'zone') + ['status' => 'free']);
        return back()->with('success', '✅ Cama registrada.');
    }

    public function bedAssign(Request $request, $id) {
        $bed = Bed::findOrFail($id);
        $patient = Patient::findOrFail($request->patient_id);
        $bed->status = 'occupied'; $bed->patient_id = $patient->id; $bed->save();
        $patient->status = 'hospitalized'; $patient->save();
        AuditService::log('bed_assigned', ['bed' => $bed->code, 'patient' => $patient->name]);
        return back()->with('success', '🛏️ Paciente asignado.');
    }

    public function bedDischarge($id) {
        $bed = Bed::findOrFail($id);
        if ($bed->patient) { $patient = $bed->patient; $patient->status = 'discharged'; $patient->save(); }
        $bed->status = 'free'; $bed->patient_id = null; $bed->save();
        AuditService::log('bed_discharge', ['bed' => $bed->code]);
        return back()->with('success', '✅ Cama liberada.');
    }

    // ==========================================
    // FARMACIA (Inventario + IA)
    // ==========================================
    public function farmaciaControl() {
        $medicamentos = PharmacyInventory::where('type', 'medicamento')->get();
        $insumos = PharmacyInventory::where('type', 'insumo')->get();
        $totalItems = PharmacyInventory::count();
        $criticos = PharmacyInventory::whereColumn('stock', '<=', 'min_stock')->count();
        $porCaducar = PharmacyInventory::where('expiry_date', '<=', now()->addDays(60))->count();
        
        return view('super.farmacia', compact('medicamentos', 'insumos', 'totalItems', 'criticos', 'porCaducar'));
    }

    public function pharmaStore(Request $request) {
        PharmacyInventory::create($request->all());
        AuditService::log('pharma_stock_added', ['item' => $request->name, 'qty' => $request->stock]);
        return back()->with('success', '✅ Insumo/Medicamento agregado al inventario.');
    }

    public function pharmaUpdate(Request $request, $id) {
        $item = PharmacyInventory::findOrFail($id);
        $item->update($request->all());
        return back()->with('success', '✅ Inventario actualizado.');
    }

    public function pharmaDispense(Request $request) {
        $item = PharmacyInventory::findOrFail($request->item_id);
        if ($item->stock < $request->quantity) {
            return back()->with('error', '🚨 Sin stock suficiente.');
        }
        $item->decrement('stock', $request->quantity);
        AuditService::log('pharma_dispensed', ['item' => $item->name, 'qty' => $request->quantity]);
        return back()->with('success', '💊 Medicamento dispensado.');
    }

    public function pharmaDelete($id) {
        PharmacyInventory::findOrFail($id)->delete();
        return back()->with('success', '🗑️ Eliminado del inventario.');
    }

    // ==========================================
    // ENTERPRISE
    // ==========================================
    public function auditIndex() {
        $auditLogs = [];
        try {
            $logsCursor = DB::connection('mongodb')->getCollection('audit_logs')->find([], ['sort' => ['timestamp' => -1], 'limit' => 50]);
            foreach ($logsCursor as $doc) { $auditLogs[] = $doc; }
        } catch (\Exception $e) {}
        return view('super.auditoria', compact('auditLogs'));
    }
    public function kpisIndex() { return view('super.kpis'); }
    public function cumplimientoIndex() { return view('super.cumplimiento'); }
}
