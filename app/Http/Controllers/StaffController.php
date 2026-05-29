<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Specialty;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with('specialty')->get();
        $specialties = Specialty::all();
        return view('modules.staff', compact('staff', 'specialties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'level' => 'required|in:A,B,C',
            'specialty_id' => 'required|exists:specialties,id',
        ]);

        Staff::create($request->only('name', 'level', 'specialty_id'));

        // Log de auditoría
        \App\Models\AuditLog::create([
            'user_email' => auth()->user()->email,
            'action' => 'staff_created',
            'description' => 'Creó al personal: ' . $request->name . ' (Nivel ' . $request->level . ')',
            'ip_address' => $request->ip()
        ]);

        return back()->with('success', 'Personal agregado correctamente.');
    }
}
