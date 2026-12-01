<?php
$note = readline('Quel est votre note ?');

switch ($note) {
    case 10:
        echo 'Tu es tout chanceux';
        break;
    
    default:
        echo 'Vous avec la moyenne';
        break;
}

/* if ($note > 10) {
    echo 'Vous avec la moyenne';
} else if ($note === 10) {
  echo 'Tu es tout chanceux';
}
else {
    echo 'Vous etes bete';
}
 */