<?php
function bonjour ($nom = null) {
    if ($nom === null) {
     return 'Bonjour !' ."\n";
    }
    return 'Bonjour ' . $nom ."\n";
}
$salutation  =  readline('Veuillez entrer votre nom : ');

$message = bonjour($salutation);
echo $message;