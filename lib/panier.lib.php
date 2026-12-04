<?php
/**
 * gere identifiant du panier dans la session uilisateur
 * @param object $cnx objet connexion bd
 * @return int id du panier
 */
function validerPanierSession($cnx)
{
    if (!isset($_SESSION['idPanier'])) {

        $idPanier = 0;
        if (isset($_COOKIE['teetim-panier'])) {
            $numeroPanier = $_COOKIE['teetim-panier'];
            $idPanier = obtenirIdPanier($cnx, $numeroPanier);
        }
        //verifier valeurs existe dans bd
        if ($idPanier === 0) {
            $numeroPanier = uniqid('teetim', true); // chaine 29 charac
            setcookie('teetim-panier', $numeroPanier, time() + 365 * 24 * 3600);
            $idPanier = creerPanier($cnx, $numeroPanier);
        }
        //stocker id panier dans session utilisateur
        $_SESSION['idPanier'] = $idPanier;
    }
    return $_SESSION['idPanier'];
}

function obtenirIdPanier($cnx, $numeroPanier)
{
    $resultat=lire($cnx, "SELECT id FROM panier WHERE code = ?", [$numeroPanier]); // pas concatener danger
    if (count($resultat) > 0) {
        return $resultat[0]->id;
    }
}

function creerPanier($cnx, $chariot)
{
    return creer($cnx, "INSERT INTO panier VALUES (NULL, ?, NOW())", [$chariot]);
} //pcq retourne int ou false

function ajouterArticle($cnx, $idPanier, $idProduit)
{
    return creer($cnx, "INSERT INTO panier_article VALUES (NULL, ?, 1, ?)", [$idProduit, $idPanier]);
}
function obtenirDetalPanier($cnx, $idPanier)
{
    $req ="SELECT pa.*, prd.nom, prd.prix, prd.fichier_image
        FROM panier_article AS pa JOIN produit AS prd ON pa.prd_id = prd.id
    WHERE pa.pan_id=?";
    return lire($cnx, $req, [$idPanier]);
}
; ?>