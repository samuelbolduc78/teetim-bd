<?php

$action = $_GET['action'] ?? false;//A accomplir action demander dans le panier ajouter, supprimer, vider, modifier, supprimer

//redigirer browser vers page panier.php
if (!$action) {
    header('Location: index.php');
}
session_start();
$idPanier = $_SESSION['idPanier'];

//inclure lib requise pour travailler avec le panier
// 2 lib :
include('lib/sql.lib.php');

include('lib/panier.lib.php');

$cnx = connexion();

switch($action){
    case 'ajouter':
        $pid = $_GET['pid'] ?? false;
        if ($pid) {
            //ajouter ce prod (dont id est $pid) au panier dont le est le $idPanier avec qte1
            ajouterArticle($cnx, $idPanier, $pid);
        }
        break;
    case 'supprimer':
        //pour le tp3
        break;
    case 'modifier':
        //pour le tp3
        break;
    default:
        //pour le tp3 (else)
        break;
}

header('Location: panier.php');//redigirer browser vers page panier.php
; ?> 