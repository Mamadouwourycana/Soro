<?php
$nombre = (int)readline("Veuillez entre le nom d'etudiats enseignes :");
$etudiants =[];
for ($i=1; $i < $nombre ; $i++) { 
   $nom  = readline("veullez entre un nom $i :");
    $etudiants [] = $nom ;
}
echo "=== listes de etudiants ===";
foreach ($etudiants as $index => $nom) {
    echo($index + 1) . ".$nom"
}



?>