<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;

class IngestaController extends Controller {
    
    public function index() {
        return view('super.ingesta');
    }

    public function uploadPadron(Request $request) {
        $request->validate([
            'datafile' => 'required|mimes:csv,txt'
        ]);

        $path = $request->file('datafile')->getRealPath();
        $file = fopen($path, 'r');
        
        // Leer encabezados
        $headers = fgetcsv($file);
        
        $verifiedCount = 0;
        $notFoundCount = 0;

        // Leer filas
        while (($row = fgetcsv($file)) !== FALSE) {
            if (count($row) < 4) continue;

            $cedula = trim($row[0]);
            $nivel = trim($row[3] ?? 'General');
            $doctorado = isset($row[4]) && strtolower(trim($row[4])) == '1' ? true : false;

            // Buscar en nuestra base de datos por Cédula
            $staff = Staff::where('cedula_profesional', $cedula)->first();

            if ($staff) {
                // ¡Cruce exitoso! El médico es REAL
                $staff->is_in_padron = true;
                $staff->is_verified = true;
                $staff->trust_score = 100; // Nivel máximo de confianza
                $staff->level = $nivel;
                $staff->has_doctorate = $doctorado;
                $staff->save();
                $verifiedCount++;
            } else {
                $notFoundCount++;
            }
        }

        fclose($file);

        return back()->with('success', "✅ Cruce de datos completado: {$verifiedCount} médicos verificados en el padrón. {$notFoundCount} registros del CSV no encontrados en el sistema.");
    }
}
