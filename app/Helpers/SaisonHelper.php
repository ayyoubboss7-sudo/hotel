<?php

namespace App\Helpers;

use Carbon\Carbon;

class SaisonHelper
{
    public static function getCoefficient(string $date): float
    {
        $mois = Carbon::parse($date)->month;

        return match(true) {
            in_array($mois, [6, 7, 8])  => 1.5,  // Été — haute saison
            in_array($mois, [3, 4, 5])  => 1.0,  // Printemps — prix normal
            in_array($mois, [9, 10, 11])=> 1.1,  // Automne — légère hausse
            in_array($mois, [12, 1, 2]) => 0.8,  // Hiver — basse saison
            default                     => 1.0,
        };
    }

    public static function getNom(string $date): string
    {
        $mois = Carbon::parse($date)->month;

        return match(true) {
            in_array($mois, [6, 7, 8])  => (float) env('SAISON_ETE', 1.5),  // Été — haute saison
            in_array($mois, [3, 4, 5])  => (float) env('SAISON_PRINTEMPS', 1.0),  // Printemps
            in_array($mois, [9, 10, 11])=> (float) env('SAISON_AUTOMNE', 1.1),  
            in_array($mois, [12, 1, 2]) => (float) env('SAISON_HIVER', 0.8),  
            default                     => 'Normal',
        };
    }

    public static function calculerMontant(float $prixBase, string $dateDebut, string $dateFin): float
    {
        $debut = Carbon::parse($dateDebut);
        $fin   = Carbon::parse($dateFin);
        $total = 0;

        // Calcul jour par jour pour gérer les séjours multi-saisons
        $current = $debut->copy();
        while ($current->lt($fin)) {
            $coeff  = self::getCoefficient($current->toDateString());
            $total += $prixBase * $coeff;
            $current->addDay();
        }

        return round($total, 2);
    }
}