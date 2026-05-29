<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\SpecialtyStudy;
use App\Models\Prescription;
use App\Models\Patient;
class ImagenologiaController extends Controller {
    public function index() {
        $pending = SpecialtyStudy::where('type', 'imagenologia')->where('status', 'pending')->get();
        $done = SpecialtyStudy::where('type', 'imagenologia')->where('status', 'done')->latest()->take(5)->get();
        $patients = Patient::all();
        return view('profiles.imagenologia.dashboard', compact('pending', 'done', 'patients'));
    }
    public function storeStudy(Request $request) {
        SpecialtyStudy::create($request->validate(['patient_id'=>'required', 'study_name'=>'required', 'observations'=>'nullable']) + ['doctor_id' => 2, 'type' => 'imagenologia', 'status' => 'pending']);
        return back()->with('success', 'Estudio de imagen solicitado.');
    }
    public function uploadResult(Request $request, $id) {
        SpecialtyStudy::findOrFail($id)->update(['status' => 'done', 'results' => $request->results]);
        return back()->with('success', 'Diagnóstico de imagen subido.');
    }
    public function prescribe(Request $request) {
        Prescription::create($request->validate(['patient_id'=>'required', 'medicamento'=>'required', 'dosis'=>'required']) + ['medico_c_id' => 4, 'status' => 'signed_a', 'in_cuadro_basico' => 1, 'ia_notes' => 'Generada desde Imagenología']);
        return back()->with('success', 'Receta enviada a Farmacia.');
    }
}
