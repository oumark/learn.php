<?php
// phpinfo();


$note = [13, 15, 16];
$eleves = [
    "CM2" => ['kone', 'duakon', 'tre'],
    "terminale" => ['morokro', 'diomande']
];

foreach ($eleves as $classe => $listEleve) {
    // var_dump($classe);
    echo "LA classe $classe \n";
    echo "<br>";
    // die();
    echo "Liste des élèves \n";
    foreach ($listEleve as $eleve) {
        echo "<br>";
        echo $eleve;
    }
    // echo "L'élève" . $eleves[$key] . " est dans la classe $key \n";
}

