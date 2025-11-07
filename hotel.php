<?php
// Tableau de couleurs
$couleurs = ["rouge", "bleu", "vert", "jaune", "noir"];

// Afficher les couleurs disponibles
echo "Couleurs disponibles : " . implode(",", $couleurs) . "\n";

// Demander une couleur à l'utilisateur
echo "Entrez une couleur : ";
$couleur_saisie = trim(fgets(STDIN));

// Vérifier si la couleur est dans le tableau (insensible à la casse)
if (in_array(strtolower($couleur_saisie), array_map('strtolower', $couleurs))) {
    echo "La couleur \"$couleur_saisie\" est présente dans le tableau.\n";
} else {
    echo "La couleur \"$couleur_saisie\" n'est pas présente dans le tableau.\n";
}
