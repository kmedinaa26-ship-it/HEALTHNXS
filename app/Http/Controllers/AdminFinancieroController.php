<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\HospitalFinance;
class AdminFinancieroController extends Controller {
    public function dashboard() {
        $ingresos = HospitalFinance::where('type', 'ingreso')->sum('amount');
        $egresos = HospitalFinance::where('type', 'egreso')->sum('amount');
        $balance = $ingresos - $egresos;
        $recent = HospitalFinance::latest()->take(10)->get();
        return view('profiles.finanzas.dashboard', compact('ingresos', 'egresos', 'balance', 'recent'));
    }
    public function store(Request $request) {
        HospitalFinance::create($request->validate(['concept'=>'required', 'type'=>'required', 'amount'=>'required|numeric', 'category'=>'required', 'date'=>'required']));
        return back()->with('success', 'Movimiento financiero registrado.');
    }
    public function exportCSV() {
        $headers = ['Content-Type' => 'text/csv'];
        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Concepto', 'Tipo', 'Monto', 'Categoría', 'Fecha']);
            foreach (HospitalFinance::all() as $f) { fputcsv($file, [$f->id, $f->concept, $f->type, $f->amount, $f->category, $f->date]); }
            fclose($file);
        };
        return response()->streamDownload($callback, 'reporte_financiero_'.now()->format('Ymd').'.csv', $headers);
    }
}
