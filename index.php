<?php

require_once __DIR__ . "/controller/authController.php";
require_once __DIR__ . "/controller/patient.controller.php";

echo "\nBienvenue " . $user["nom"] . PHP_EOL;

echo "1. Demander une consultation" . PHP_EOL;
echo "2. Consulter l'historique" . PHP_EOL;
echo "3. Deconnexion" . PHP_EOL;

$choix = readline("Votre choix : ");

if ($choix == 1) {
    demanderConsultation($user);
}

if ($choix == 2) {
    echo "Historique des consultations\n";
}