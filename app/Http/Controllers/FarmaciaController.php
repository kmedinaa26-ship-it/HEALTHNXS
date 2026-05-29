<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Prescription;
use App\Models\Dispensation;
use App\Models\CuadroBasico;
use App\Models\Supplier;
use App\Models\StockMovement;

class FarmaciaController extends Controller {
    public function dashboard() {
        $total = CuadroBasico::count(); 
        $lowStock = CuadroBasico::where('stock', '<', 50)->count(); 
        $okStock = $total - $lowStock;
        $expired = CuadroBasico::where('expiry_date', '<', now())->count(); 
        $okExpiry = $total - $expired;
        $pendingPrescriptions = Prescription::where('status', 'signed_a')->count(); 
        $dispensedToday = Dispensation::whereDate('created_at', today())->count();
        return view('profiles.farmacia.dashboard', compact('lowStock', 'okStock', 'total', 'expired', 'okExpiry', 'pendingPrescriptions', 'dispensedToday'));
    }
    public function catalogoView() { $stock = CuadroBasico::with('supplier')->orderBy('nombre_medicamento')->get(); return view('profiles.farmacia.catalogo', compact('stock')); }
    public function entradasView() { $stock = CuadroBasico::orderBy('nombre_medicamento')->get(); return view('profiles.farmacia.entradas', compact('stock')); }
    public function surtirView() { $pendingPrescriptions = Prescription::where('status', 'signed_a')->get(); return view('profiles.farmacia.surtir', compact('pendingPrescriptions')); }
    public function kardexView() { $kardex = StockMovement::with('medicine')->latest()->paginate(20); return view('profiles.farmacia.kardex', compact('kardex')); }
    public function proveedoresView() { $suppliers = Supplier::all(); return view('profiles.farmacia.proveedores', compact('suppliers')); }
    public function addMedicine(Request $request) { CuadroBasico::create($request->validate(['nombre_medicamento'=>'required', 'sustancia_activa'=>'required', 'costo_aprox'=>'required|numeric', 'stock'=>'required|integer', 'expiry_date'=>'required|date', 'lote'=>'required'])); return back()->with('success', 'Nuevo medicamento registrado.'); }
    public function dispense($id) {
        $p = Prescription::findOrFail($id); Dispensation::create(['prescription_id' => $id, 'staff_id' => 7, 'status' => 'dispensed']); $p->update(['status' => 'dispensed']);
        $med = CuadroBasico::where('nombre_medicamento', $p->medicamento)->first(); if($med) { $med->decrement('stock', 1); StockMovement::create(['cuadro_basico_id' => $med->id, 'type' => 'salida', 'quantity' => 1, 'reference' => 'Receta Pcte #'.$p->patient_id]); }
        return redirect('/farmacia/surtir')->with('success', 'Receta surtida y stock actualizado.');
    }
    public function addStock(Request $request) { $med = CuadroBasico::findOrFail($request->cuadro_basico_id); $med->increment('stock', $request->quantity); $med->update(['lote' => $request->lote, 'expiry_date' => $request->expiry_date]); StockMovement::create(['cuadro_basico_id' => $med->id, 'type' => 'entrada', 'quantity' => $request->quantity, 'reference' => 'Lote: '.$request->lote]); return redirect('/farmacia/entradas')->with('success', 'Entrada registrada.'); }
    public function addSupplier(Request $request) { Supplier::create($request->validate(['name'=>'required', 'contact'=>'required'])); return redirect('/farmacia/proveedores')->with('success', 'Proveedor registrado.'); }
}
