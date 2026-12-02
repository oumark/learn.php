<?php

declare(strict_types=1);

function somme(int $a, int $b): int
{
    return $a + $b;
}

$nbr1 = (int)readline('Veuillez entrer le premier nombre ');
$nbr2 = (int)readline('Veuillez entrer le deuxième nombre ');

echo somme($nbr1, $nbr2);