<?php

$ligne = 5;
$colonne = 4;
$n_positif = 0;
$n_negatif = 0;
$n_paire = 0;

$tab = [];
$max = null;

for ($i = 1; $i < 5; $i++) {
    for ($j = 1; $j < 4; $j++) {

        $valeur = (int) readline("Veuillez entrer une valeur : ");
        $tab[$i][$j] = $valeur;
        if ($max == null || $tab[$i][$j] > $max) {
            $max = $tab[$i][$j];
        }
        if ($tab[$i][$j] > 0) {

            echo "Nombre positif\n";
            $n_positif++;
        } elseif ($tab[$i][$j] < 0) {
            echo "Nombre négatif\n";
            $n_negatif++;
        }

        if ($tab[$i][$j] % 2 == 0) {
            echo "Le nombre est pair\n";
            $n_paire++;
        }
    }
}
echo " ======== les matrices ==========";

echo "Nombres positifs : $n_positif\n";
echo "Nombres négatifs : $n_negatif\n";
echo "Nombres pairs : $n_paire\n";
echo "La plus grande valeur saisie est : $max\n";
