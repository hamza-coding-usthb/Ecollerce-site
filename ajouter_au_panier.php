<?php
session_start();
require_once('pannier.php'); 

if (isset($_POST['idProduit'], $_POST['libelleProduit'], $_POST['prixProduit'], $_POST['imgProduit'], $_POST['categorie'])) {
    $idProduit = $_POST['idProduit'];
    $libelleProduit = $_POST['libelleProduit'];
    $prixProduit = $_POST['prixProduit'];
    $imgProduit = $_POST['imgProduit'];
    $categorie = $_POST['categorie'];
    $qteProduit = 1; 

    // Utilisez la fonction d'ajout du pannier.php
    ajouterArticle($idProduit, $libelleProduit, $qteProduit, $prixProduit, $imgProduit, $categorie );

    
} 
?>
