<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Bed;
use App\Models\Staff;
use App\Models\HospitalFinance;
use App\Models\Insurance;

class SuperAdminController extends Controller {
    public function dashboard() {
        $patients = Patient::where('status', 'hospitalized')->take(5)->get();
        $totalBeds = Bed::count();
        $occupiedBeds = Bed::where('status', 'occupied')->count();
        $percentage = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100) : 0;
        $ingresos = HospitalFinance::where('type', 'ingreso')->sum('amount');
        $staffCount = Staff::count();
        $insurances = Insurance::all();
        
        return view('dashboard', compact('patients', 'totalBeds', 'occupiedBeds', 'percentage', 'ingresos', 'staffCount', 'insurances'));
    }

    public function patientsIndex() { 
        $patients = Patient::all(); 
        return view('super.pacientes', compact('patients')); 
    }
    public function bedsIndex() { 
        $beds = Bed::with('patient')->get(); 
        return view('super.camas', compact('beds')); 
    }
    public function staffIndex() { 
        $staff = Staff::all(); 
        return view('super.personal', compact('staff')); 
    }
    public function specialtiesIndex() { 
        return view('super.especialidades'); 
    }
    public function insurancesIndex() { 
        $insurances = Insurance::all();
        return view('super.aseguradoras', compact('insurances')); 
    }
    public function auditsIndex() { 
        return view('super.auditoria'); 
    }
}
