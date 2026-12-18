<?php

function calculerMontant(int $couverts, int $jours, int $prixCouvert, int $ecart): int
{
    $repas = $couverts * $jours;
    $base  = $repas * $prixCouvert;                 // R5 : prix de base

    $montant = $base;
    if ($ecart >= 2 && $ecart <= 4) {               // R5 : majoration express
        $montant += intdiv($base, 10);
    }

    if ($repas >= 100) {                            // R6 : remise grand groupe
        $montant -= intdiv($montant, 10);
    }

    return intdiv($montant + 99, 100) * 100;        // R7 : centaine supérieure
}