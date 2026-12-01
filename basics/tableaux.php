<?php
$notes1 = array(10, 15, 20);
$notes2 = [12, 13, 14, [10, 13]];
$eleve = [
    'nom' => 'Koné',
    'prenoms' => 'Sidoungna Oumar',
    'notes' => [10, 12, 18]
];
$eleve['telephone'] = '0102030405';
// print_r($eleve);

// QUIZ
$classe = [
    [
        'nom' => 'Koné',
        'prenoms' => 'Sidoungna Oumar',
        'notes' => [10, 12, 18]
    ],
    [
        'nom' => 'DUAKON',
        'prenoms' => 'Ange',
        'notes' => [19, 17, 18]
    ],
    [
        'nom' => 'KARAMOKO',
        'prenoms' => 'Ennui',
        'notes' => [9, 7, 2]
    ]
];

// Affiche la deuxième note de KARAMOKO
echo $classe [2]['notes'][1];
