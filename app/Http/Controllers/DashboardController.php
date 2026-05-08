<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $kpis = [
            [
                'label' => 'Débit actuel',
                'value' => 4.2,
                'unit' => 'm³/h',
                'delta' => -3.2,
                'sparkline' => [3.8, 4.0, 4.1, 3.9, 4.3, 4.5, 4.2, 4.0, 3.8, 4.1, 4.2, 4.2],
            ],
            [
                'label' => 'Pression réseau',
                'value' => 3.8,
                'unit' => 'bar',
                'delta' => 1.5,
                'sparkline' => [3.5, 3.6, 3.7, 3.6, 3.8, 3.9, 3.7, 3.8, 3.8, 3.9, 3.8, 3.8],
            ],
            [
                'label' => 'Alertes actives',
                'value' => 3,
                'unit' => '',
                'delta' => -25.0,
                'sparkline' => [5, 4, 6, 3, 2, 4, 5, 3, 3, 4, 3, 3],
            ],
            [
                'label' => 'Économies ce mois',
                'value' => 2100,
                'unit' => 'MAD',
                'delta' => 12.4,
                'sparkline' => [1200, 1400, 1600, 1500, 1800, 1900, 1750, 2000, 2050, 2100, 2100, 2100],
            ],
        ];

        $alertesTicker = [
            ['severity' => 'critique', 'message' => 'Fuite détectée — zone Piscine', 'capteur' => 'CAP-03', 'time' => '12 min'],
            ['severity' => 'modéré', 'message' => 'Pression anormale — zone Spa', 'capteur' => 'CAP-04', 'time' => '38 min'],
            ['severity' => 'faible', 'message' => 'Dérive progressive — zone Cuisine', 'capteur' => 'CAP-01', 'time' => '2h 14min'],
        ];

        $debitData = [2.1, 2.3, 2.0, 1.9, 1.8, 1.7, 1.9, 2.2, 2.5, 2.8, 3.1, 3.4, 3.6, 3.8, 6.2, 4.1, 3.5, 3.2, 3.0, 2.8, 2.5, 2.3, 2.1, 2.0];
        $zones = ['Cuisine', 'Chambres', 'Piscine', 'Spa', 'Extérieur'];
        $zoneData = [320, 280, 450, 390, 210];
        $zonePrevData = [340, 310, 420, 370, 230];

        return view('dashboard.index', compact('kpis', 'alertesTicker', 'debitData', 'zones', 'zoneData', 'zonePrevData'));
    }

    public function capteurs()
    {
        $capteurs = [
            ['id' => 'CAP-01', 'type' => 'Débit', 'zone' => 'Cuisine', 'valeur' => 1.2, 'unite' => 'm³/h', 'statut' => 'actif', 'batterie' => 92, 'signal' => 'fort', 'lastSeen' => '2 min'],
            ['id' => 'CAP-02', 'type' => 'Pression', 'zone' => 'Chambres', 'valeur' => 3.5, 'unite' => 'bar', 'statut' => 'actif', 'batterie' => 87, 'signal' => 'fort', 'lastSeen' => '1 min'],
            ['id' => 'CAP-03', 'type' => 'Débit', 'zone' => 'Piscine', 'valeur' => 0.8, 'unite' => 'm³/h', 'statut' => 'actif', 'batterie' => 45, 'signal' => 'moyen', 'lastSeen' => '5 min'],
            ['id' => 'CAP-04', 'type' => 'Pression', 'zone' => 'Spa', 'valeur' => 4.1, 'unite' => 'bar', 'statut' => 'hors ligne', 'batterie' => 12, 'signal' => 'faible', 'lastSeen' => '3h 22min'],
            ['id' => 'CAP-05', 'type' => 'Débit', 'zone' => 'Extérieur', 'valeur' => 0.4, 'unite' => 'm³/h', 'statut' => 'actif', 'batterie' => 78, 'signal' => 'fort', 'lastSeen' => '30 sec'],
            ['id' => 'CAP-06', 'type' => 'Pression', 'zone' => 'Cuisine', 'valeur' => 3.8, 'unite' => 'bar', 'statut' => 'actif', 'batterie' => 65, 'signal' => 'moyen', 'lastSeen' => '1 min'],
            ['id' => 'CAP-07', 'type' => 'Débit', 'zone' => 'Chambres', 'valeur' => 2.1, 'unite' => 'm³/h', 'statut' => 'actif', 'batterie' => 93, 'signal' => 'fort', 'lastSeen' => '45 sec'],
            ['id' => 'CAP-08', 'type' => 'Pression', 'zone' => 'Piscine', 'valeur' => 3.2, 'unite' => 'bar', 'statut' => 'actif', 'batterie' => 81, 'signal' => 'fort', 'lastSeen' => '2 min'],
        ];

        return view('dashboard.capteurs', compact('capteurs'));
    }

    public function alertes()
    {
        $alertes = [
            ['id' => 1, 'severity' => 'critique', 'description' => 'Fuite détectée — zone Piscine', 'capteur' => 'CAP-03', 'zone' => 'Piscine', 'confiance' => 91, 'time' => '12 min', 'resolved' => false],
            ['id' => 2, 'severity' => 'modéré', 'description' => 'Pression anormale — zone Spa', 'capteur' => 'CAP-04', 'zone' => 'Spa', 'confiance' => 74, 'time' => '38 min', 'resolved' => false],
            ['id' => 3, 'severity' => 'faible', 'description' => 'Dérive progressive — zone Cuisine', 'capteur' => 'CAP-01', 'zone' => 'Cuisine', 'confiance' => 55, 'time' => '2h 14min', 'resolved' => false],
            ['id' => 4, 'severity' => 'critique', 'description' => 'Débit excessif — zone Extérieur', 'capteur' => 'CAP-05', 'zone' => 'Extérieur', 'confiance' => 88, 'time' => '4h 02min', 'resolved' => true],
            ['id' => 5, 'severity' => 'modéré', 'description' => 'Variation température — zone Chambres', 'capteur' => 'CAP-07', 'zone' => 'Chambres', 'confiance' => 62, 'time' => '6h 15min', 'resolved' => true],
        ];

        return view('dashboard.alertes', compact('alertes'));
    }

    public function rapports()
    {
        $rapport = [
            'mois' => 'Avril 2026',
            'consommation_totale' => 1850,
            'economies' => 2100,
            'fuites_detectees' => 3,
            'fuites_resolues' => 2,
            'score_sante' => 74,
        ];

        $tendance = [1920, 2100, 1980, 2050, 1850, 1760];
        $tendancePrev = [2100, 2250, 2180, 2200, 2050, 1920];

        $daily = [62, 58, 65, 61, 59, 63, 67, 72, 68, 64, 60, 58, 55, 57, 62, 65, 68, 70, 66, 63, 61, 59, 64, 62, 60, 58, 56, 61, 63, 60];

        $zoneBreakdown = [
            'zones' => ['Cuisine', 'Chambres', 'Piscine', 'Spa', 'Extérieur'],
            'values' => [320, 280, 450, 390, 210],
        ];

        return view('dashboard.rapports', compact('rapport', 'tendance', 'tendancePrev', 'daily', 'zoneBreakdown'));
    }

    public function roi()
    {
        return view('dashboard.roi');
    }

    public function resolve($id)
    {
        return response()->json([
            'success' => true,
            'message' => "Alerte #{$id} résolue avec succès",
        ]);
    }
}
