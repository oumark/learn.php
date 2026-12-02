<?php

$ids = [10, 20, 30]; // indexé ~ TABLE OF NUMBER
$membre = ['nom' => 'Koffi', 'age' => 34]; // associatif ~ INDEX BY VARCHAR2
$membres = [ // tableau de tableaux ~ TABLE OF RECORD
    ['id' => 1, 'nom' => 'Koffi', 'salaire' => 250000.0, 'categorie' => 'A'],
    ['id' => 2, 'nom' => 'Awa', 'salaire' => 410000.0, 'categorie' => 'B'],
    ['id' => 3, 'nom' => 'Yao', 'salaire' => 180000.0, 'categorie' => 'A'],
];

$ids[] = 40;

// SELECT * FROM MEMBERS WHERE categorie = 'A'
/* foreach ($membres as $membre_) {
    # code...
    if($membre_['categorie'] === 'A'){
        var_dump($membre_);
    }
} */

$membresDeLaCategorieA = array_filter($membres, fn($membre_) => $membre_['categorie'] === 'A');
print_r(array_column($membresDeLaCategorieA, 'nom'));
// var_dump(count($ids));


