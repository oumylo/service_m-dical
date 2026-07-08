<?php

function trouverMedecinDisponible(array $medecins): array|null
{
    $resultat = array_filter($medecins, fn($m) => $m["disponible"] === true);
    return array_values($resultat)[0] ?? null;
}

function estimerPrix(string $symptomes): int
{
    return 5000;
}

function creerConsultation(array &$consultations, int $idPatient, string $symptomes, int $idMedecin, int $prix): int
{
    $nouvelIndex = empty($consultations) ? 0 : max(array_keys($consultations)) + 1;

    $consultations[$nouvelIndex] = [
        "id" => $nouvelIndex,
        "idPatient" => $idPatient,
        "idMedecin" => $idMedecin,
        "symptomes" => $symptomes,
        "prix" => $prix,
        "statut" => "En attente",
    ];

    return $nouvelIndex;
}

function notifierMedecins(array $medecins, int $idConsultation): void
{
    
}


function traiterDemandeConsultation(array &$consultations, array $medecins, array $user, string $symptomes, bool $confirmation): array
{
    $medecin = trouverMedecinDisponible($medecins);

    if ($medecin === null) {
        return ["succes" => false, "raison" => "aucun_medecin"];
    }

    $prix = estimerPrix($symptomes);

    if (!$confirmation) {
        return ["succes" => false, "raison" => "annulee", "medecin" => $medecin, "prix" => $prix];
    }

    $idConsultation = creerConsultation($consultations, $user["id"], $symptomes, $medecin["id"], $prix);
    notifierMedecins($medecins, $idConsultation);

    return ["succes" => true, "medecin" => $medecin, "prix" => $prix, "idConsultation" => $idConsultation];
}