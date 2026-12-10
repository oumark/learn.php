<?php
//  $chiffre = null ;
//  while ($chiffre !== 10 ) {
//      $chiffre = (int)readline("Entrez une heure  : ");
//      break;
//  }
//  echo "Bravo vous avez gagné !"; 
 
// for ($i= 0; $i < 10; $i++) {
//     echo "- $i \n";
// } ;


// $notes = [10, 12, 15, 18, 20, 5, 8, 9, 11, 14];
// $eleves = [
//     'cm1' => ['Jean','abdel'],
//     'cm2' => ['Sophie','marie']
// ];
// foreach ($eleves as $classe => $listeEleves) {
//     echo "la Classe : $classe\n";
//     foreach ($listeEleves as $eleve) {
//         echo "- $eleve\n";
//     }
// }
// echo "---------------------\n";


// $debut = 8;
// $fin = 20;
// $hdemande = readline("Entrez une heure : ");
// if ($hdemande < $debut || $hdemande > $fin) {
//     echo "Désolé nous sommes fermés !";
// } else {
//     echo "Bienvenue !";
// }

$notes = [10, 12, 15, 18, 20, 5, 8, 9, 11, 14];
$sum = array_sum($notes);
$count = count($notes);
echo " vous avez " . round ($sum / $count, 2) . " de moyenne  !";
