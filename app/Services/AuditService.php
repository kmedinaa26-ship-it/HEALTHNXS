<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AuditService {
    
    // Registrar evento en MongoDB Atlas
    public static function log($action, $details = []) {
        try {
            DB::connection('mongodb')->getCollection('audit_logs')->insertOne([
                'user_id' => Auth::id(),
                'user_name' => Auth::user()->name ?? 'Sistema',
                'action' => $action,
                'details' => $details,
                'ip' => request()->ip(),
                'timestamp' => now()->toDateTimeString(),
            ]);
        } catch (\Exception $e) {
            // Si falla Mongo, no romper el sistema
            logger("Error audit log: " . $e->getMessage());
        }
    }
}
