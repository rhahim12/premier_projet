<?php
function calculerMoyenne($nombres) {
    if (empty($nombres)) {
        return null; // ou false, selon ce que vous préférez pour signaler une erreur
    }
    $somme = array_sum($nombres);
    $nombreElements = count($nombres);
    return $somme / $nombreElements;
}


$moyenne = calculerMoyenne([10, 15, 28]);
echo "Moyenne : " . $moyenne;
?>
