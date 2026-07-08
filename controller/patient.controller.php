<?php

require_once __DIR__ . "/../model/consultation.model.php";
require_once __DIR__ . "/../service/consultation.service.php";
require_once __DIR__ . "/../utils/validator.php";
require_once __DIR__ . "/../utils/view.utils.php";
require_once __DIR__ . "/../view/consultation.view.php";

function demanderConsultation(array $user): void
{
    global $medecins, $consultations, $saisie, $required, $errorExist, $showError;

    do {
        $errors = [];
        $symptomes = $saisie("Decrivez vos symptomes : ");
        $required($errors, "Les symptomes sont obligatoires.", $symptomes, "symptomes");
        $showError($errors);
    } while ($errorExist($errors));

    
    $medecin = trouverMedecinDisponible($medecins);
    if ($medecin === null) {
        afficherAucunMedecin();
        return;
    }

    $prix = estimerPrix($symptomes);
    afficherMedecinEtPrix($medecin, $prix);

    $reponse = $saisie("Valider la demande ? (o/n) : ");
    $confirmation = (strtolower($reponse) === "o");

    $resultat = traiterDemandeConsultation($consultations, $medecins, $user, $symptomes, $confirmation);

    if (!$resultat["succes"]) {
        afficherDemandeAnnulee();
        return;
    }

    afficherConsultationEnregistree($resultat["idConsultation"]);
}