<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Specialty;
use App\Models\Insurance;
use App\Models\Bed;
use App\Models\Service;
use App\Models\Staff;
use App\Models\Patient;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Super Admin
        User::create(['name' => 'Super Admin', 'email' => 'super.admin207@gmail.com', 'password' => bcrypt('123456789'), 'role' => 'superadmin']);

        // 2. Especialidades (9)
        Specialty::insert([['name'=>'Cardiología'],['name'=>'Traumatología'],['name'=>'Medicina Interna'],['name'=>'Pediatría'],['name'=>'Neurología'],['name'=>'Oncología'],['name'=>'Ginecología'],['name'=>'Urgenciología'],['name'=>'Cirugía General']]);

        // 3. Aseguradoras
        Insurance::insert([['name'=>'IMSS'],['name'=>'ISSSTE'],['name'=>'Seguro Popular'],['name'=>'Privado']]);

        // 4. Camas (20)
        for($i=101; $i<=105; $i++) { foreach(['A','B'] as $b) { Bed::create(['room_number'=>(string)$i, 'bed_number'=>$b, 'status'=>rand(1,10)>3?'occupied':'available']); } }
        Bed::create(['room_number'=>'UCI', 'bed_number'=>'1', 'status'=>'occupied']);

        // 5. Servicios
        Service::insert([['name'=>'Consulta General','cost'=>800.00],['name'=>'Cirugía Mayor','cost'=>45000.00],['name'=>'Rayos X','cost'=>2500.00],['name'=>'Resonancia Magnética','cost'=>8000.00],['name'=>'Terapia Intensiva (Diario)','cost'=>15000.00]]);

        // 6. Personal (Roles A, B, C, Enfermera, Secretaria)
        Staff::insert([
            ['name'=>'Dr. Pérez (Cirujano)','level'=>'A','specialty_id'=>9],
            ['name'=>'Dra. Gómez (Cardióloga)','level'=>'A','specialty_id'=>1],
            ['name'=>'Dr. Sánchez (Residente)','level'=>'B','specialty_id'=>3],
            ['name'=>'Dra. Luna (Residente)','level'=>'B','specialty_id'=>4],
            ['name'=>'Pasante López','level'=>'C','specialty_id'=>1],
            ['name'=>'Enf. María Torres','level'=>'Enfermera','specialty_id'=>8],
            ['name'=>'Enf. Ana Ruiz','level'=>'Enfermera','specialty_id'=>3],
            ['name'=>'Sec. Laura Díaz','level'=>'Secretaria','specialty_id'=>9]
        ]);

        // 7. Pacientes (Ocupando camas aleatorias)
        $occupiedBeds = Bed::where('status', 'occupied')->pluck('id')->toArray();
        $insurances = Insurance::pluck('id')->toArray();
        $names = ['Juan Soto','Ana Ríos','Luis Paz','María Vega','Carlos Rojas','Elena Fuentes','Pedro Gómez','Sofía Hernández'];
        foreach($names as $name) {
            if(count($occupiedBeds) > 0) {
                Patient::create(['name'=>$name, 'status'=>'hospitalized', 'bed_id'=>array_shift($occupiedBeds), 'insurance_id'=>$insurances[array_rand($insurances)]]);
            }
        }
    }
}
