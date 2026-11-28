<?php
// $active = true ;
// $connect = false ;
// if ($connect) {
//     echo "Utilisateur active";
// }
// else {
//     echo "Utilisateur connect";
// }
// $telephone = null;
// echo ($telephone);

// var_dump($telephone);
// $fichers = fopen("index.php","r") ;
// echo $fichers ;
// $prénom = "Moussa";
// $Message = "Bonjour";
// echo " Bonjour $prénom .\n";
// echo 'Bonjour $prénom'
// $etudiants = [
//     "nom" => "Diop",
//      "Prénom" => "Moussa",
//       "age" => 20

// ];
// echo $etudiants["nom"] ;
$fruits = [
    "Pomme",
    "Prime",
    "Pomme de terre"
];
echo $fruits[2];
var_dump($fruits);
foreach ($fruits as $index => $fruits) {
    echo "$index : $fruits";
};

?>
