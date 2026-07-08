<?php

function afficherMedecinEtPrix(array $medecin, int $prix): void
{
    echo "Medecin trouve : {$medecin['nom']} ({$medecin['specialite']})\n";
    echo "Prix estime : $prix FCFA\n";
}

function afficherAucunMedecin(): void
{
    echo "Aucun medecin disponible pour le moment.\n";
}

function afficherDemandeAnnulee(): void
{
    echo "Demande annulee.\n";
}

function afficherConsultationEnregistree(int $idConsultation): void
{
    echo "Consultation #$idConsultation enregistree avec le statut 'En attente'.\n";
}