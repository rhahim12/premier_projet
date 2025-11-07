<?php
function afficherClesEtValeurs($cheminFichier) {
    if (!file_exists($cheminFichier)) {
        echo "Fichier introuvable.";
        return;
    }

    $fichier = fopen($cheminFichier, "r");

    while (!feof($fichier)) {
        $ligne = trim(fgets($fichier));

        // Ignorer les lignes vides
        if ($ligne === "") continue;

        // Séparer la ligne en clé et valeur
        $parts = explode(":", $ligne, 2);

        if (count($parts) === 2) {
            $cle = trim($parts[0]);
            $valeur = trim($parts[1]);

            echo "Clé : $cle\n";
            echo "Valeur : $valeur\n";
        }
    }

    fclose($fichier);
}

// Exemple d'utilisation
afficherClesEtValeurs("utilisateur.txt");
?>
