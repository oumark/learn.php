<?php

declare(strict_types=1);

const TAUX = 0.35;
const PLAFOND = 7004;

$salaire = (int)readline("Quel est votre salaire de base ?");
$cotisation =  $salaire * TAUX;

if ($cotisation > PLAFOND) {
    echo (PLAFOND);
} else {
    echo ($cotisation);
}

// var_dump($salaire * TAUX);
// echo ($salaire * TAUX);
