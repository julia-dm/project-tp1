<?php 

# public/index.php

/***********************
 * Chargement des dépendances 
 * ici seulement config.php
 * qui se trouve 1 niveau en 
 * dessous
***********************/
require_once'../config.php';

/***********************
*Routage entre les diverses vues 
***********************/
// si non existance de la var 
// $_GET nomée 'p'
if (!isset($_GET['p'])){
    // nous sommes dans l'accueil
    include ROOT_PATH."/view/homepage.php";

}elseif(in_array($_GET['p'],ARRAY_VALID_PAGES)){

     include ROOT_PATH."/view/".$_GET['p'].".php";
}else {
     
     include ROOT_PATH."/view/error404.php";
}

//test de const 
//echo "Racine du projet :".ROOT_PATH;
// affichage des pages accéptées 
//echo "<pre>";
//print_r(ARRAY_VALID_PAGES);
//echo "</pre>";
