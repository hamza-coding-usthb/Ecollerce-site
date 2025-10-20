
<?php


function creationPanier(){
   if (!isset($_SESSION['panier'])){
      $_SESSION['panier'] = array();
      $_SESSION['panier']['imgProduit'] = array();
      $_SESSION['panier']['idGlobalProduit'] = array(); // Champ pour l'ID global unique
      $_SESSION['panier']['libelleProduit'] = array();
      $_SESSION['panier']['qteProduit'] = array();
      $_SESSION['panier']['prixProduit'] = array();
      $_SESSION['panier']['verrou'] = false;
   }
   return true;
}

function ajouterArticle($idProduit, $libelleProduit, $qteProduit, $prixProduit, $imgProduit, $categorie){
   // Si le panier existe
   if (creationPanier() && !isVerrouille()){
      $idGlobalProduit = genererIdGlobal($idProduit, $categorie);

      // Vérifiez si le produit existe déjà dans le panier
      $positionProduit = array_search($idGlobalProduit, $_SESSION['panier']['idGlobalProduit']);
      if ($positionProduit !== false){
         $_SESSION['panier']['qteProduit'][$positionProduit] += $qteProduit;
      } else {
         // Sinon, ajoutez le produit au panier
         $_SESSION['panier']['idGlobalProduit'][] = $idGlobalProduit;
         $_SESSION['panier']['libelleProduit'][] = $libelleProduit;
         $_SESSION['panier']['qteProduit'][] = $qteProduit;
         $_SESSION['panier']['prixProduit'][] = $prixProduit;
         $_SESSION['panier']['imgProduit'][] = $imgProduit;
      }
   } else {
      echo "Un problème est survenu veuillez contacter l'administrateur du site.";
   }
}

function supprimerArticle($idProduit){
   // Si le panier existe
   if (creationPanier() && !isVerrouille()){
      // Nous allons passer par un panier temporaire
      $tmp = array();
      $tmp['idGlobalProduit'] = array();
      $tmp['libelleProduit'] = array();
      $tmp['qteProduit'] = array();
      $tmp['prixProduit'] = array();
      $tmp['imgProduit'] = array();
      $tmp['verrou'] = $_SESSION['panier']['verrou'];

      for ($i = 0; $i < count($_SESSION['panier']['idGlobalProduit']); $i++){
         if ($_SESSION['panier']['idGlobalProduit'][$i] !== $idProduit){
            array_push($tmp['idGlobalProduit'], $_SESSION['panier']['idGlobalProduit'][$i]);
            array_push($tmp['libelleProduit'], $_SESSION['panier']['libelleProduit'][$i]);
            array_push($tmp['qteProduit'], $_SESSION['panier']['qteProduit'][$i]);
            array_push($tmp['prixProduit'], $_SESSION['panier']['prixProduit'][$i]);
            array_push($tmp['imgProduit'], $_SESSION['panier']['imgProduit'][$i]);
         }
      }
      // On remplace le panier en session par notre panier temporaire à jour
      $_SESSION['panier'] = $tmp;
      // On efface notre panier temporaire
      unset($tmp);
   } else {
      echo "Un problème est survenu veuillez contacter l'administrateur du site.";
   }
}

function modifierQTeArticle($idProduit, $qteProduit, $categorie){
   // Si le panier existe
   if (creationPanier() && !isVerrouille()){
      // Si la quantité est positive on modifie sinon on supprime l'article
      if ($qteProduit > 0){
         // Recherche du produit dans le panier
         $idGlobalProduit = genererIdGlobal($idProduit, $categorie);
         $positionProduit = array_search($idGlobalProduit, $_SESSION['panier']['idGlobalProduit']);
         if ($positionProduit !== false){
            $_SESSION['panier']['qteProduit'][$positionProduit] = $qteProduit;
         }
      } else {
         supprimerArticle($idGlobalProduit);
      }
   } else {
      echo "Un problème est survenu veuillez contacter l'administrateur du site.";
   }
}

function MontantGlobal(){
   $total = 0;
   for ($i = 0; $i < count($_SESSION['panier']['idGlobalProduit']); $i++){
      $total += $_SESSION['panier']['qteProduit'][$i] * $_SESSION['panier']['prixProduit'][$i];
   }
   return $total;
}

function isVerrouille(){
   if (isset($_SESSION['panier']) && $_SESSION['panier']['verrou']){
      return true;
   } else {
      return false;
   }
}

function compterArticles(){
   if (isset($_SESSION['panier'])){
      return count($_SESSION['panier']['idGlobalProduit']);
   } else {
      return 0;
   }
}

function supprimePanier(){
   unset($_SESSION['panier']);
}

function genererIdGlobal($idProduit, $categorie){
   return $idProduit . '_' . $categorie;
}

?>
