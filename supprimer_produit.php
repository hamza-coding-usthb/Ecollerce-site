<?php
session_start();
require_once('pannier.php'); // Include your cart functions

if (isset($_POST['productIndex'])) {
    
        supprimerArticle($_POST['productIndex']);
   
} 
?>
