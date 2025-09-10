<?php

// Exemple procédural simple : calcul du prix TTC
define('TVA_RATE', 0.20);

/**
 * Calcule le prix TTC
 *
 * @param float $ht Prix hors taxes
 * @return float Prix TTC
 */
function prixTtc(float $ht): float
{
    return $ht * (1 + TVA_RATE);
}

$prixHt = 100;
echo "Prix TTC = " . prixTtc($prixHt) . " €";
