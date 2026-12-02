<?php

// Exercice 1 => Demander à l'utilisateur de saisir un nombre et afficher la table de multiplication de ce nombre jusqu'à 10.


/* $nombre= readline("veuillez rentrer un nombre ");
for ($i = 1 ; $i<=10; $i++){
    echo $nombre * $i . "\n";
} */

// Exercice 2 => Demander à l'utilisateur un nombre compris entre 10 et 100 jusqu'à ce qu'il saisisse un nombre correct.

/* $nombre = null;
// $nombre = readline("Veuillez saisir un nombre entre 10 et 100 : ");
while ($nombre < 10 || $nombre > 100) {
    $nombre = readline("Veuillez saisir un nombre entre 10 et 100 : ");
    if ($nombre < 10 || $nombre > 100) {
        echo ("veuillez saisir un nombre correct \n");
    } else {

        break;
    }

}

echo "Votre nombre est juste : $nombre"; */

$note = [13, 15, 16];
$eleves = [
    "CM2" => ['kone', 'duakon', 'tre'],
    "terminale" => ['morokro', 'diomande']
];

foreach($eleves as $key => $classe){
    var_dump($classe);
    die();
    foreach ($key as $key => $eleve) {
        # code...
    }
    echo "L'élève" . $eleves[$key] . " est dans la classe $key \n";
}

/* foreach ($note as $value) {
    echo $value;
}
 */