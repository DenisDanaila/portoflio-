<?php
//début du PHP

//affichage de toutes les variables 
print_r($_POST);
print "<br/>";
print "<br/>";
print $_POST['nom']."<br/>";
print "<br/>";
print $_POST['email']."<br/>";
print "<br/>";
print $_POST['message']."<br/>";
print "<br/>";

print date('d/m/Y H:i:s');
print "<br/>";

//opérateur ternaire
$toto = 6;
$nbr = ($toto<10)?($toto):($toto%10);
print $nbr;

//sans opérateur ternaire
$toto = 47;
if ($toto<10) {
    $nbr = $toto;
} else {
    $nbr = $toto%10;
}
print $nbr;
print "<br/>";

//constantes
define("auteur","John Doe");
echo auteur;
print "<br/>";

define("annee",2024);
echo annee;
print "<br/>";

//références
$toto = 100; // la variable $toto est initialisée à la valeur 100
$testvar = &$toto; // la variable $testvar fait référence à $toto
$toto++; // on change la valeur de $toto
echo $testvar; // qui est répercutée sur $testvar qui vaut alors 101
print "<br/>";print "<br/>";

//fonctions prédéfinies
print rand(1,100);
print "<br/>";

//formater un nombre
print number_format (1000000.3333,2,","," "); 
print "<br/>"; print "<br/>";

//tableaux
$tab = array("Benjamin", "Jean", "Mario");
print "Le tableau contient : <br/>";
foreach ($tab as $value) {
    print $value."<br/>";
}
print "<br/>";print "<br/>";

//fonctions définies par l'utilisateur
function convertir($heures, $minutes) {
    echo 60*$heures + $minutes; 
}

//fonctions utilisateurs
function essai($user, $pass) {
echo "USER: $user PASSWORD: $pass";
}
call_user_func("essai", "Benjamin","1975");
call_user_func("convertir", 2,21); //appel de la fonction convertir
print "<br/>";print "<br/>";


//fin du PHP
?> 