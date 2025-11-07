<?php
// Tableau initial de notes
$notes = [12, 15, 14, 9, 18];

// Afficher les notes actuelles
echo "Notes actuelles : " . implode(", ", $notes) . "\n";

// Demander l'index
echo "Entrez l'index de la note à modifier (0 à " . (count($notes) - 1) . "): ";
$index = (int)trim(fgets(STDIN));

// Vérifier l'index
if ($index >= 0 && $index < count($notes)) {
    // Demander la nouvelle note
    echo "Entrez la nouvelle note : ";
    $nouvelle_note = (float)trim(fgets(STDIN));

    // Modifier la note
    $notes[$index] = $nouvelle_note;

    // Afficher les notes mises à jour
    echo "Notes mises à jour : " . implode(", ", $notes) . "\n";
} else {
    echo "Index invalide.\n";
}
