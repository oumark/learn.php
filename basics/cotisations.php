<?php

declare(strict_types=1);

/* const TAUX = 0.35;
const PLAFOND = 7004;

$salaire = (int)readline("Quel est votre salaire de base ?");
$cotisation =  $salaire * TAUX;

if ($cotisation > PLAFOND) {
    echo (PLAFOND);
} else {
    echo ($cotisation);
} */

// var_dump($salaire * TAUX);
// echo ($salaire * TAUX);
$plafond = null;
var_dump(!$plafond === true);
die();

function cotisation(float $salaire, float $taux, ?float $plafond = null): float
{
    $cotis = $salaire * $taux;
    // return $plafond !== null ? min($cotis, $plafond) : $cotis;
    return $plafond ? min($cotis, $plafond) : $cotis;
   /*  if ($plafond !== null) {
        if ($cotis > $plafond)
            return ($plafond);
        else
            return ($cotis);
    } else
        return ($cotis); */
}

$salaire = (float)readline('Veuillez entrer le salaire ');
$taux = (float)readline('Veuillez entrer le taux  ');

echo cotisation($salaire, $taux, 7004);

