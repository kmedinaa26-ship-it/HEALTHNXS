<?php
namespace App\Services;

class TrustScoreService {
    
    // Calcula el nivel de confianza basado en documentos
    public static function calculateTrust($staff) {
        $score = 20; // Base

        // ¿Subió INE/Identificación? (+30%)
        if ($staff->user && $staff->user->email) { // Simulamos que si tiene email verificado, sube
            $score += 30;
        }

        // ¿Tiene cédula profesional y es válida? (+50%)
        if ($staff->cedula_profesional && self::validateCedula($staff->cedula_profesional)) {
            $score += 50;
        } elseif ($staff->cedula_profesional) {
            // Tiene cédula pero es inválida -> Penalización
            $score -= 10; 
        }

        return max(0, min(100, $score)); // Clamp entre 0 y 100
    }

    // Validación estructural de Cédula (Simula consulta a RENAPO/SEP)
    public static function validateCedula($cedula) {
        // Una cédula real usualmente tiene entre 7 y 9 dígitos numéricos
        return preg_match('/^[0-9]{7,9}$/', $cedula);
    }

    // Obtener color y etiqueta para la vista
    public static function getTrustLevel($score) {
        if ($score >= 80) return ['label' => 'Confiable', 'color' => '#059669', 'bg' => '#ECFDF5', 'icon' => 'shield-check'];
        if ($score >= 50) return ['label' => 'Revisar', 'color' => '#D97706', 'bg' => '#FFFBEB', 'icon' => 'alert-triangle'];
        return ['label' => 'Riesgo', 'color' => '#DC2626', 'bg' => '#FEF2F2', 'icon' => 'shield-alert'];
    }
}
