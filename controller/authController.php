<?php

require_once __DIR__ . "/../model/users.model.php";
require_once __DIR__ . "/../service/auth.service.php";
require_once __DIR__ . "/../utils/view.utils.php";

$telephone = $saisie("Telephone : ");
$password = $saisie("Mot de passe : ");

$user = $auth($users, $telephone, $password);

if ($user === null) {
    echo "Identifiants incorrects\n";
    exit;
}

echo "Connexion reussie\n";