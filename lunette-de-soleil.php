<?php

session_start();
include_once 'fonction.php';
$bdd=bdd();

?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>EcomProject</title>
    <meta name="keywords" content="EcomProject">
    <meta name="description" content="EcomProject, votre destination de confiance pour des solutions">
    <meta name="author" content="EcomProject">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/icons/favicon-16x16.png">
    <link rel="manifest" href="assets/images/icons/site.html">
    <link rel="mask-icon" href="assets/images/icons/safari-pinned-tab.svg" color="#666666">
    <link rel="shortcut icon" href="assets/images/icons/favicon.ico">
    <meta name="apple-mobile-web-app-title" content="EcomProject">
    <meta name="application-name" content="EcomProject">
    <meta name="msapplication-TileColor" content="#cc9966">
    <meta name="msapplication-config" content="assets/images/icons/browserconfig.xml">
    <meta name="theme-color" content="#ffffff">
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Main CSS File -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/plugins/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="assets/css/plugins/magnific-popup/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/plugins/nouislider/nouislider.css">
    <link rel="stylesheet" href="assets/css/skins/skin-demo-5.css">
    <link rel="stylesheet" href="assets/css/demos/demo-5.css">
    <link rel="stylesheet" href="assets/css/demos/demo-155.css">
    <style>
                 
        .intro-slide {
                position: relative;
            }
        
            .intro-slide::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.4); 
            }
        
            .intro-content {
                position: relative;
                z-index: 1;
            }
        
            .intro-subtitle,
            .intro-title,
            .intro-text,
            .btn {
                color: #fff; 
            }

           
            </style>
</head>

<body >
    <div class="page-wrapper">
    <?php include_once 'header.php';  ?> 
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Remove the "show" class from the dropdown menu
            var dropdownMenu = document.querySelector("#showandhide");
            dropdownMenu.classList.remove("show");
        });
    </script>
        <main class="main">
            <div class="intro-slider-container mb-0">
                <div class="intro-slider owl-carousel owl-theme owl-nav-inside owl-light" data-toggle="owl" data-owl-options='{"nav": false, "dots": false}'>
                    <div class="intro-slide" style="background-image: url(assets/images/ecomproject/sunset-reflection-sunglasses-nature-elegance-generated-by-ai.jpg);">
                        <div class="container intro-content text-center" style="margin-top: 200px;">
                            <h1 class="intro-title text-white" >Lunette de soleil</h1><!-- End .intro-title -->
                            <style>
                                    .btn.btn-primary:hover {
        color: black !important;
        
    }
    .btn-product.btn-cart:hover {
        background-color: #c96!important;
    }

                            </style>
                        </div><!-- End .intro-content -->
                    </div><!-- End .intro-slide -->
                </div><!-- End .intro-slider owl-carousel owl-theme -->
            </div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-2">
                <div class="container-fluid">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html" style="font-size: 18px;font-weight:500;color:#000;">Acceuil</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #c96;font-size: 18px;font-weight:400">ecomproject de soleil</li>
                    </ol>
                </div><!-- End .container-fluid -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
                <div class="container-fluid">
        			<div class="toolbox">
        				<div class="toolbox-left">
                            <a href="#" class="sidebar-toggler" style="font-size: 15px;letter-spacing: 0.012em;"><i class="icon-bars"></i>Filtrer</a>
        				</div><!-- End .toolbox-left -->


                        <?php
                                                                                

                                                                                $req=$bdd->prepare("Select count(*) from produit WHERE type_menture = 1 ");//0 veut dire vue,1 soleil
                                                                                  $req->execute();
                                                                                
                                                                                  while(($dns8= $req->fetch()) )
                                                                                  {$totl=$dns8[0];}
        
                                                                                  if(isset($_GET['nombre'])){
                                                                                    $tmp=$_GET['nombre'];
                                                                                    $req=$bdd->prepare("Select * from produit WHERE type_menture = 1 LIMIT $tmp");//0 veut dire vue,1 soleil
                                                                                    $req->execute();
                                                                                  
                                                                                    $soustotl=0;
                                                                                    while(($dns8= $req->fetch()) )
                                                                                    {$soustotl++;}
                                                                                }else{
                                                                                    $soustotl=0;
                                                                                    $req=$bdd->prepare("Select * from produit WHERE type_menture = 1 LIMIT 16");//0 veut dire vue,1 soleil
                                                                                    $req->execute();
                                                                                  
                                                                                    while(($dns8= $req->fetch()) )
                                                                                    {$soustotl++;}
                                                                                }
                    ?>

                        <div class="toolbox-center">
                            <div class="toolbox-info" style="letter-spacing: 0.012em;font-size: 15px;">
                            Affichage de <span style="color: #cc9966;letter-spacing: 0.012em;"><?= $soustotl; ?> sur <?= $totl; ?></span> produits
                            </div><!-- End .toolbox-info -->
                        </div><!-- End .toolbox-center -->

        				<div class="toolbox-right">
                            <div class="toolbox-sort">
        						<label for="sortby" style="font-size: 15px;letter-spacing: 0.012em;">Trier par</label>
        						<div class="select-custom">
									<select name="sortby" id="sortby" class="form-control" style="color: #000;font-size: 15px;letter-spacing: 0.012em;">
                                    <option selected="" disabled style="color: #000;font-size: 15px;letter-spacing: 0.012em;">Trier</option>
                                       <option value="0"  style="color: #000;font-size: 15px;letter-spacing: 0.012em;">Le moins chére</option>
										<option value="1" style="color: #000;font-size: 15px;letter-spacing: 0.012em;">Le plus chére</option>
									</select>
								</div>
        					</div><!-- End .toolbox-sort -->
        				</div><!-- End .toolbox-right -->
        			</div><!-- End .toolbox -->
                    <script>
    // Fonction pour rediriger avec le paramètre "trie" lorsque la sélection change
    document.getElementById('sortby').addEventListener('change', function() {
        var selectedValue = this.value;
        var currentURL = window.location.href;

        // Créez une expression régulière pour rechercher et remplacer le paramètre "trie" s'il existe
        var regex = /[?&]trie=([^&#]*)/;

        // Vérifiez si le paramètre "trie" existe dans l'URL
        var hasTrieParam = regex.test(currentURL);

        if (hasTrieParam) {
            // Si le paramètre "trie" existe, remplacez sa valeur par la nouvelle valeur sélectionnée
            var newURL = currentURL.replace(regex, function(match) {
                return match.includes('?') ? '?' + 'trie=' + selectedValue : '&' + 'trie=' + selectedValue;
            });
        } else {
            // Si le paramètre "trie" n'existe pas, ajoutez-le à l'URL
            var separator = currentURL.includes('?') ? '&' : '?';
            var newURL = currentURL + separator + 'trie=' + selectedValue;
        }

        // Redirigez l'utilisateur vers la nouvelle URL
        window.location.href = newURL;
    });
</script>

                    <div class="products">
                        <div class="row">

                        <?php
                            if(isset($_GET['genre']) || isset($_GET['marque']) || isset($_GET['form']) || isset($_GET['couleur']) || isset($_GET['categorieuv']) || isset($_GET['typeverre']))
                            {

                                $conditions = [];
    
                                if(isset($_GET['genre'])){
                                    $branchecked = $_GET['genre'];
                                    $genreConditions = "id_genre IN (" . implode(',', $branchecked) . ")";
                                    $conditions[] = $genreConditions;
                                }
                            
                                if(isset($_GET['marque'])){
                                    $branchecked = $_GET['marque'];
                                    $marqueConditions = "id_marque IN (" . implode(',', $branchecked) . ")";
                                    $conditions[] = $marqueConditions;
                                }
                                if(isset($_GET['categorieuv'])){
                                    $branchecked = $_GET['categorieuv'];
                                    $formConditions = "id_categoruv IN (" . implode(',', $branchecked) . ")";
                                    $conditions[] = $formConditions;
                                }
                            
                                if(isset($_GET['form'])){
                                    $branchecked = $_GET['form'];
                                    $formConditions = "idform IN (" . implode(',', $branchecked) . ")";
                                    $conditions[] = $formConditions;
                                }
                            
                                if(isset($_GET['couleur'])){
                                    $branchecked = $_GET['couleur'];
                                    $couleurConditions = "idcouleur IN (" . implode(',', $branchecked) . ")";
                                    $conditions[] = $couleurConditions;
                                }
                                if(isset($_GET['typeverre'])){
                                    $branchecked = $_GET['typeverre'];
                                    $couleurConditions = "id_type_verre IN (" . implode(',', $branchecked) . ")";
                                    $conditions[] = $couleurConditions;
                                }
                            
                                $nombre=16;$i=0;
                                if(isset($_GET['nombre'])){
                                    $nombre = $_GET['nombre'];
                                    $nombre=$nombre+16;
                                    $i=1;
                                }

                                $trier = "ORDER BY id ASC";

                                if (isset($_GET['trie'])) {
                                    $triii = $_GET['trie'];
                                    if ($triii == 0) {
                                        $trier = "ORDER BY prix ASC";
                                    } else {
                                        $trier = "ORDER BY prix DESC";
                                    }
                                }
                                
                                $whereClause = implode(' OR ', $conditions);
                                

                                                                                $req=$bdd->prepare("SELECT * FROM produit WHERE type_menture = 1 AND ($whereClause) $trier LIMIT $nombre");//0 veut dire vue,1 soleil
                                                                                $req->execute();
                                                                                
                                                                                while(($dns8= $req->fetch()) )
                                                                                             {
                               ?>
                                               <div class="col-6 col-md-4 col-lg-4 col-xl-3 col-xxl-2">
                                                   <div class="product" >
                                                       <figure class="product-media">
                                                           <span class="product-label label-new"><?php echo $dns8[23];?></span>
                                                           <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>">
                                                               <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="Product image" class="product-image">
                                                               <img src="assets/images/ecomproject/<?php echo $dns8[10];?>" alt="Product image" class="product-image-hover">
                                                           </a>
                                                           <div class="product-action product-action-dark">
                                                           <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "j".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[3]; ?>" data-img="<?php echo $dns8[9]; ?>" data-categ="<?php echo "1"; ?>"><span>Add to cart</span></a>
                                                               <script>
$(document).ready(function() {
    $('#<?php echo "j".$dns8[0]; ?>').on('click', function(e) {
        e.preventDefault();
        var idProduit = $(this).data('id');
        var libelleProduit = $(this).data('libelle');
        var prixProduit = $(this).data('prix');
        var imgProduit = $(this).data('img');
        var categ = $(this).data('categ');

        $.ajax({
            type: 'POST',
            url: 'ajouter_au_panier.php', // Nom de votre script PHP de gestion du panier
            data: {
                idProduit: idProduit,
                libelleProduit: libelleProduit,
                prixProduit: prixProduit,
                imgProduit: imgProduit,
                categorie : categ
            },
            success: function(response) {
                location.reload();
            },

        });
    });
});
</script>
                                                           </div><!-- End .product-action -->
                                                       </figure><!-- End .product-media -->
                                                       <div class="product-body">
                                                           <h3 class="product-title"><a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="font-size: 20px;">
                                                           <?php
                                                                                           $req1=$bdd->prepare("Select * from marque where id=".$dns8[4]);
                                                                                           $req1->execute();
                                                                                           
                                                                                             while(($dns81= $req1->fetch()) )
                                                                                             {
                                                                                               echo $dns81[1];
                                                                                             }
                                                           ?>
                                                           </a></h3>
                                                           <div class="product-cat" style="margin-top:6px;">
                                                               <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="color: #ddd;font-size: 14px;"><?php echo $dns8[1];?></a>
                                                           </div><!-- End .product-cat -->
                                                           <?php if($dns8[15]==0) {?>
                                                               <div class="product-price">
                                                                   <span class="new-price" style="color: #c96;"><?php echo $dns8[3]; ?> DA</span>
                                                               </div>
                                                          <?php } else { ?>
                                                               <div class="product-price">
                                                                   <span class="new-price" style="color: #c96;"><?php echo $dns8[16]; ?> DA</span>
                                                                   <span class="old-price"> <?php echo $dns8[3]; ?>DA</span>
                                                               </div>
                                                           <?php }?>
                                                           <div class="product-nav product-nav-thumbs">
                                                                   <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" class="active">
                                                                       <img src="assets/images/ecomproject/<?php echo $dns8[11];?>" alt="product desc">
                                                                   </a>
                                                                   <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>">
                                                                       <img src="assets/images/ecomproject/<?php echo $dns8[12];?>" alt="product desc">
                                                                   </a>
                               
                                                                   <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>">
                                                                       <img src="assets/images/ecomproject/<?php echo $dns8[10];?>" alt="product desc">
                                                                   </a>
                                                           </div>
                                                       </div>
                   
                                                   </div><!-- End .product -->
                                               </div><!-- End .col-sm-6 col-lg-4 col-xl-3 -->
                                               <?php }?>
    
                                    <?php
                                    
                            }
                            else
                            { ?>
                                                    <?php
                                                     $nombre=16;$i=0;
                                                     if(isset($_GET['nombre'])){
                                                         $nombre = $_GET['nombre'];
                                                         $nombre=$nombre+16;
                                                         $i=1;
                                                     }

                                                     
                                $trier = "ORDER BY id ASC";

                                if (isset($_GET['trie'])) {
                                    $triii = $_GET['trie'];
                                    if ($triii == 0) {
                                        $trier = "ORDER BY prix ASC";
                                    } else {
                                        $trier = "ORDER BY prix DESC";
                                    }
                                }

                                                                                             $req=$bdd->prepare("Select * from produit where type_menture=1 $trier LIMIT $nombre");//0 veut dire vue,1 soleil
                                                                                             $req->execute();
                                                                                           
                                                                                             while(($dns8= $req->fetch()) )
                                                                                             {
                               ?>
                                               <div class="col-6 col-md-4 col-lg-4 col-xl-3 col-xxl-2">
                                                   <div class="product" >
                                                       <figure class="product-media">
                                                           <span class="product-label label-new"><?php echo $dns8[23];?></span>
                                                           <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>">
                                                               <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="Product image" class="product-image">
                                                               <img src="assets/images/ecomproject/<?php echo $dns8[10];?>" alt="Product image" class="product-image-hover">
                                                           </a>
                                                           
                                                           <div class="product-action product-action-dark">
                                                           <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "i".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[3]; ?>" data-img="<?php echo $dns8[9]; ?>" data-categ="<?php echo "1"; ?>"><span>Add to cart</span></a>
                                                               <script>
$(document).ready(function() {
    $('#<?php echo "i".$dns8[0]; ?>').on('click', function(e) {
        e.preventDefault();
        var idProduit = $(this).data('id');
        var libelleProduit = $(this).data('libelle');
        var prixProduit = $(this).data('prix');
        var imgProduit = $(this).data('img');
        var categ = $(this).data('categ');

        $.ajax({
            type: 'POST',
            url: 'ajouter_au_panier.php', // Nom de votre script PHP de gestion du panier
            data: {
                idProduit: idProduit,
                libelleProduit: libelleProduit,
                prixProduit: prixProduit,
                imgProduit: imgProduit,
                categorie : categ
            },
            success: function(response) {
                location.reload();
            },

        });
    });
});
</script>
                                                           </div><!-- End .product-action -->
                                                       </figure><!-- End .product-media -->
                                                       <div class="product-body">
                                                           <h3 class="product-title"><a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="font-size: 20px;color:#000;">
                                                           <?php
                                                                                           $req1=$bdd->prepare("Select * from marque where id=".$dns8[4]);
                                                                                           $req1->execute();
                                                                                           
                                                                                             while(($dns81= $req1->fetch()) )
                                                                                             {
                                                                                               echo $dns81[1];
                                                                                             }
                                                           ?>
                                                           </a></h3>
                                                           <div class="product-cat" style="margin-top:6px;">
                                                               <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="color: #000;font-size: 14px;"><?php echo $dns8[1];?></a>
                                                           </div><!-- End .product-cat -->
                                                           <?php if($dns8[15]==0) {?>
                                                               <div class="product-price">
                                                                   <span class="new-price" style="color: #c96;"><?php echo $dns8[3]; ?> DA</span>
                                                               </div>
                                                          <?php } else { ?>
                                                               <div class="product-price">
                                                                   <span class="new-price" style="color: #c96;"><?php echo $dns8[16]; ?> DA</span>
                                                                   <span class="old-price"> <?php echo $dns8[3]; ?>DA</span>
                                                               </div>
                                                           <?php }?>
                                                           <div class="product-nav product-nav-thumbs">
                                                                   <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" class="active">
                                                                       <img src="assets/images/ecomproject/<?php echo $dns8[11];?>" alt="product desc">
                                                                   </a>
                                                                   <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>">
                                                                       <img src="assets/images/ecomproject/<?php echo $dns8[12];?>" alt="product desc">
                                                                   </a>
                               
                                                                   <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>">
                                                                       <img src="assets/images/ecomproject/<?php echo $dns8[10];?>" alt="product desc">
                                                                   </a>
                                                           </div>
                                                       </div>
                   
                                                   </div><!-- End .product -->
                                               </div><!-- End .col-sm-6 col-lg-4 col-xl-3 -->
                                               <?php }?>
                            <?php 
                            }
                            ?>

                        </div><!-- End .row -->

                        <div class="load-more-container text-center">
                            <a href="#" class="btn btn-outline-darker btn-load-more" id="voir-plus" style="color:black;">Voir plus de résultats <i class="icon-refresh"></i></a>
                        </div><!-- End .load-more-container -->
                        <script>
    document.addEventListener("DOMContentLoaded", function() {
        var btnVoirPlus = document.getElementById("voir-plus");
        btnVoirPlus.addEventListener("click", function(e) {
            
            e.preventDefault();
            
            if(<?php echo $i; ?>==0)
            var nombre = <?php echo 32; ?>; 
            else var nombre = <?php echo $nombre; ?>; 


            var urlActuelle = window.location.href;
            if (urlActuelle.indexOf("?") !== -1) {
                // L'URL contient déjà des paramètres, ajoutez le nouveau paramètre avec "&"
                urlActuelle += "&nombre=" + nombre;
            } else {
                // L'URL n'a pas de paramètres, ajoutez le nouveau paramètre avec "?"
                urlActuelle += "?nombre=" + nombre;
            }
            window.location.href = urlActuelle;
        });
    });
</script>

                    </div><!-- End .products -->

                    <div class="sidebar-filter-overlay"></div><!-- End .sidebar-filter-overlay -->
                    <aside class="sidebar-shop sidebar-filter">
                        <div class="sidebar-filter-wrapper">
                            <form id="myForm" action="" method="GET">
                            <div class="widget widget-clean">
                                <label style="cursor:pointer;"><i class="icon-close" style="cursor:pointer;" id="customSubmitButton"></i>Filtrer <button type="submit" style="display: none;"></button></label>
                                <a href="#" class="sidebar-filter-clear">Supprimer Tout</a>
                            </div>
                            <script>
                                document.getElementById("customSubmitButton").addEventListener("click", function() {
                                    document.getElementById("myForm").submit();
                                });

                            </script>
                            

                            <div class="widget widget-collapsible">
                                <h3 class="widget-title">
                                    <a data-toggle="collapse" href="#widget-1" role="button" aria-expanded="true" aria-controls="widget-1">
                                        Genre
                                    </a>
                                </h3>

                                <div class="collapse show" id="widget-1">
                                    <div class="widget-body">
                                        <div class="filter-items filter-items-count">
                                        <?php
                                      $req818=$bdd->prepare("Select * from genre");
                                      $req818->execute();
                                      $i=1;
                                      while(($dns818= $req818->fetch()) )
                                      {                         
                                        $checked = [];
                                        if(isset($_GET['genre']))
                                        {
                                            $checked = $_GET['genre'];
                                        }                              
                               ?>

                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="cat-<?php echo $i; ?>" name="genre[]" value="<?= $dns818[0]; ?>"
                                                    <?php if(in_array($dns818[0], $checked)){ echo "checked"; } ?>
                                                 />
                                                    <label class="custom-control-label" for="cat-<?php echo $i; ?>"><?php echo $dns818[1]; ?></label>
                                                </div><!-- End .custom-checkbox -->
                                                <span class="item-count">
                                                <?php
                                                        $req8180=$bdd->prepare("Select count(*) from produit where type_menture=1 and id_genre=$dns818[0]");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8180= $req8180->fetch()) )
                                                        {  echo $dns8180[0];  }                                                   
                                                ?>
                                                </span>
                                            </div><!-- End .filter-item -->
                                            <?php $i++;}?> 
                                            

                                           
                                        </div><!-- End .filter-items -->
                                    </div><!-- End .widget-body -->
                                </div><!-- End .collapse -->
                            </div><!-- End .widget -->
                            <div class="widget widget-collapsible">
                                <h3 class="widget-title">
                                    <a data-toggle="collapse" href="#widget-2" role="button" aria-expanded="true" aria-controls="widget-2">
                                        Marque
                                    </a>
                                </h3><!-- End .widget-title -->

                                <div class="collapse show" id="widget-2">
                                    <div class="widget-body">
                                        <div class="filter-items filter-items-count">
                                        <?php
                                      $req818=$bdd->prepare("Select * from marque");
                                      $req818->execute();
                                      $i=1;
                                      while(($dns818= $req818->fetch()) )
                                      {     
                                        $checked = [];
                                        if(isset($_GET['marque']))
                                        {
                                            $checked = $_GET['marque'];
                                        }                                                       
                               ?>

                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="marque-<?php echo $i; ?>" name="marque[]" value="<?= $dns818[0]; ?>"
                                                    <?php if(in_array($dns818[0], $checked)){ echo "checked"; } ?>
                                                     />
                                                    <label class="custom-control-label" for="marque-<?php echo $i; ?>"><?php echo $dns818[1]; ?></label>
                                                </div><!-- End .custom-checkbox -->
                                                <span class="item-count">
                                                <?php
                                                        $req8180=$bdd->prepare("Select count(*) from produit where type_menture=1 and id_marque=$dns818[0]");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8180= $req8180->fetch()) )
                                                        {  echo $dns8180[0];  }                                                   
                                                ?>
                                                </span>
                                            </div><!-- End .filter-item -->
                                            <?php $i++;}?> 
                                            

                                           
                                        </div><!-- End .filter-items -->
                                    </div><!-- End .widget-body -->
                                </div><!-- End .collapse -->
                            </div><!-- End .widget -->
                    
                            <div class="widget widget-collapsible">
                                <h3 class="widget-title">
                                    <a data-toggle="collapse" href="#widget-3" role="button" aria-expanded="true" aria-controls="widget-3">
                                        Categorie UV
                                    </a>
                                </h3><!-- End .widget-title -->

                                <div class="collapse show" id="widget-3">
                                    <div class="widget-body">
                                        <div class="filter-items filter-items-count">
                                        <?php
                                      $req8108=$bdd->prepare("Select * from categorie_uv");
                                      $req8108->execute();
                                      $i=1;
                                      while(($dns8108= $req8108->fetch()) )
                                      {     
                                        $checked = [];
                                        if(isset($_GET['categorieuv']))
                                        {
                                            $checked = $_GET['categorieuv'];
                                        }                                                     
                               ?>

                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="categ-<?php echo $i; ?>" name="categorieuv[]" value="<?= $dns8108[0]; ?>"
                                                    <?php if(in_array($dns8108[0], $checked)){ echo "checked"; } ?>
                                                     />
                                                    <label class="custom-control-label" for="categ-<?php echo $i; ?>"><?php echo $dns8108[1]; ?></label>
                                                </div><!-- End .custom-checkbox -->
                                                <span class="item-count">
                                                <?php
                                                        $req81800=$bdd->prepare("Select count(*) from produit where type_menture=1 and id_categoruv=$dns8108[0]");
                                                        $req81800->execute();
                                                        
                                                        while(($dns81800= $req81800->fetch()) )
                                                        {  echo $dns81800[0];  }                                                   
                                                ?>
                                                </span>
                                            </div><!-- End .filter-item -->
                                            <?php $i++; }?> 
                                            

                                           
                                        </div><!-- End .filter-items -->
                                    </div><!-- End .widget-body -->
                                </div><!-- End .collapse -->
                            </div><!-- End .widget -->

                            <div class="widget widget-collapsible">
                                <h3 class="widget-title">
                                    <a data-toggle="collapse" href="#widget-6" role="button" aria-expanded="true" aria-controls="widget-6">
                                        Forme
                                    </a>
                                </h3><!-- End .widget-title -->

                                <div class="collapse show" id="widget-6">
                                    <div class="widget-body">
                                        <div class="filter-items filter-items-count">
                                        <?php 
                                      $req818=$bdd->prepare("Select * from form");
                                      $req818->execute();
                                      $i=1;
                                      while(($dns818= $req818->fetch()) )
                                      {       
                                        $checked = [];
                                        if(isset($_GET['form']))
                                        {
                                            $checked = $_GET['form'];
                                        }                                                   
                               ?>

                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="form-<?php echo $i; ?>" name="form[]" value="<?= $dns818[0]; ?>"
                                                    <?php if(in_array($dns818[0], $checked)){ echo "checked"; } ?>
                                                     />
                                                    <label class="custom-control-label" for="form-<?php echo $i; ?>"><?php echo $dns818[1]; ?></label>
                                                </div><!-- End .custom-checkbox -->
                                                <span class="item-count">
                                                <?php
                                                        $req8180=$bdd->prepare("Select count(*) from produit where type_menture=1 and idform=$dns818[0]");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8180= $req8180->fetch()) )
                                                        {  echo $dns8180[0];  }                                                   
                                                ?>
                                                </span>
                                            </div><!-- End .filter-item -->
                                            <?php $i++;}?> 
                                            

                                           
                                        </div><!-- End .filter-items -->
                                    </div><!-- End .widget-body -->
                                </div><!-- End .collapse -->
                            </div><!-- End .widget -->

                            <div class="widget widget-collapsible">
                                <h3 class="widget-title">
                                    <a data-toggle="collapse" href="#widget-4" role="button" aria-expanded="true" aria-controls="widget-4">
                                        Couleur
                                    </a>
                                </h3><!-- End .widget-title -->

                                <div class="collapse show" id="widget-4">
                                    <div class="widget-body">
                                        <div class="filter-items filter-items-count">
                                        <?php
                                      $req818=$bdd->prepare("Select * from couleur");
                                      $req818->execute();
                                      $i=1;
                                      while(($dns818= $req818->fetch()) )
                                      {  
                                        $checked = [];
                                        if(isset($_GET['couleur']))
                                        {
                                            $checked = $_GET['couleur'];
                                        }                                                        
                               ?>

                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="couleur-<?php echo $i; ?>" name="couleur[]" value="<?= $dns818[0]; ?>"
                                                    <?php if(in_array($dns818[0], $checked)){ echo "checked"; } ?>
                                                     />
                                                    <label class="custom-control-label" for="couleur-<?php echo $i; ?>"><?php echo $dns818[1]; ?></label>
                                                </div><!-- End .custom-checkbox -->
                                                <span class="item-count">
                                                <?php
                                                        $req8180=$bdd->prepare("Select count(*) from produit where type_menture=1 and idcouleur=$dns818[0]");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8180= $req8180->fetch()) )
                                                        {  echo $dns8180[0];  }                                                   
                                                ?>
                                                </span>
                                            </div><!-- End .filter-item -->
                                            <?php $i++;}?> 
                                            

                                           
                                        </div><!-- End .filter-items -->
                                    </div><!-- End .widget-body -->
                                </div><!-- End .collapse -->
                            </div><!-- End .widget -->

                            <div class="widget widget-collapsible">
                                <h3 class="widget-title">
                                    <a data-toggle="collapse" href="#widget-5" role="button" aria-expanded="true" aria-controls="widget-5">
                                        Type de verre
                                    </a>
                                </h3><!-- End .widget-title -->

                                <div class="collapse show" id="widget-5">
                                    <div class="widget-body">
                                        <div class="filter-items filter-items-count">
                                        <?php
                                      $req818=$bdd->prepare("Select * from type_verre_soleil");
                                      $req818->execute();
                                      $i=1;
                                      while(($dns818= $req818->fetch()) )
                                      {       
                                        $checked = [];
                                        if(isset($_GET['typeverre']))
                                        {
                                            $checked = $_GET['typeverre'];
                                        }                                                 
                               ?>

                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="typeverre-<?php echo $i; ?>"name="typeverre[]" value="<?= $dns818[0]; ?>"
                                                    <?php if(in_array($dns818[0], $checked)){ echo "checked"; } ?>
                                                     />
                                                    <label class="custom-control-label" for="typeverre-<?php echo $i; ?>"><?php echo $dns818[1]; ?></label>
                                                </div><!-- End .custom-checkbox -->
                                                <span class="item-count">
                                                <?php
                                                        $req8180=$bdd->prepare("Select count(*) from produit where type_menture=1 and id_type_verre=$dns818[0]");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8180= $req8180->fetch()) )
                                                        {  echo $dns8180[0];  }                                                   
                                                ?>
                                                </span>
                                            </div><!-- End .filter-item -->
                                            <?php $i++;}?> 
                                           
                                        </div><!-- End .filter-items -->
                                    </div><!-- End .widget-body -->
                                </div><!-- End .collapse -->
                            </div><!-- End .widget -->
                        </form>


                        </div><!-- End .sidebar-filter-wrapper -->
                    </aside><!-- End .sidebar-filter -->
                </div><!-- End .container-fluid -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->

        
        <?php include_once 'footer.php'; ?><!-- End .footer -->
    </div><!-- End .page-wrapper -->
    <button id="scroll-top" title="Back to Top" style="border-radius: 25px"><i class="icon-arrow-up"></i></button>

    <?php include_once 'mobile-nav.php'; ?>



    <script>
                                    $(document).ready(function () {
    $('.icon-close').on('click', function (e) {
        console.log('Clicked on .icon-close');
        $body.removeClass('sidebar-filter-active');
        $sidebarToggler.removeClass('active');
        e.preventDefault();
    });
});

                                </script>
                                <!-- Sign in / Register Modal -->
 <div class="modal fade" id="signin-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="icon-close"></i></span>
                    </button>

                    <div class="form-box">
                        <div class="form-tab">
                            <ul class="nav nav-pills nav-fill" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="signin-tab" data-toggle="tab" href="#signin" role="tab" aria-controls="signin" aria-selected="true">Sign In</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="register-tab" data-toggle="tab" href="#register" role="tab" aria-controls="register" aria-selected="false">Register</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="tab-content-5">
                                <div class="tab-pane fade show active" id="signin" role="tabpanel" aria-labelledby="signin-tab">
                                    <form action="#">
                                        <div class="form-group">
                                            <label for="singin-email">Username or email address *</label>
                                            <input type="text" class="form-control" id="singin-email" name="singin-email" required>
                                        </div><!-- End .form-group -->

                                        <div class="form-group">
                                            <label for="singin-password">Password *</label>
                                            <input type="password" class="form-control" id="singin-password" name="singin-password" required>
                                        </div><!-- End .form-group -->

                                        <div class="form-footer">
                                            <button type="submit" class="btn btn-outline-primary-2">
                                                <span>LOG IN</span>
                                                <i class="icon-long-arrow-right"></i>
                                            </button>

                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="signin-remember">
                                                <label class="custom-control-label" for="signin-remember">Remember Me</label>
                                            </div><!-- End .custom-checkbox -->

                                            <a href="#" class="forgot-link">Forgot Your Password?</a>
                                        </div><!-- End .form-footer -->
                                    </form>
                                    <div class="form-choice">
                                        <p class="text-center">or sign in with</p>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <a href="#" class="btn btn-login btn-g">
                                                    <i class="icon-google"></i>
                                                    Login With Google
                                                </a>
                                            </div><!-- End .col-6 -->
                                            <div class="col-sm-6">
                                                <a href="#" class="btn btn-login btn-f">
                                                    <i class="icon-facebook-f"></i>
                                                    Login With Facebook
                                                </a>
                                            </div><!-- End .col-6 -->
                                        </div><!-- End .row -->
                                    </div><!-- End .form-choice -->
                                </div><!-- .End .tab-pane -->
                                <div class="tab-pane fade" id="register" role="tabpanel" aria-labelledby="register-tab">
                                    <form action="#">
                                        <div class="form-group">
                                            <label for="register-email">Your email address *</label>
                                            <input type="email" class="form-control" id="register-email" name="register-email" required>
                                        </div><!-- End .form-group -->

                                        <div class="form-group">
                                            <label for="register-password">Password *</label>
                                            <input type="password" class="form-control" id="register-password" name="register-password" required>
                                        </div><!-- End .form-group -->

                                        <div class="form-footer">
                                            <button type="submit" class="btn btn-outline-primary-2">
                                                <span>SIGN UP</span>
                                                <i class="icon-long-arrow-right"></i>
                                            </button>

                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="register-policy" required>
                                                <label class="custom-control-label" for="register-policy">I agree to the <a href="#">privacy policy</a> *</label>
                                            </div><!-- End .custom-checkbox -->
                                        </div><!-- End .form-footer -->
                                    </form>
                                    <div class="form-choice">
                                        <p class="text-center">or sign in with</p>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <a href="#" class="btn btn-login btn-g">
                                                    <i class="icon-google"></i>
                                                    Login With Google
                                                </a>
                                            </div><!-- End .col-6 -->
                                            <div class="col-sm-6">
                                                <a href="#" class="btn btn-login  btn-f">
                                                    <i class="icon-facebook-f"></i>
                                                    Login With Facebook
                                                </a>
                                            </div><!-- End .col-6 -->
                                        </div><!-- End .row -->
                                    </div><!-- End .form-choice -->
                                </div><!-- .End .tab-pane -->
                            </div><!-- End .tab-content -->
                        </div><!-- End .form-tab -->
                    </div><!-- End .form-box -->
                </div><!-- End .modal-body -->
            </div><!-- End .modal-content -->
        </div><!-- End .modal-dialog -->
    </div><!-- End .modal -->
    <!-- Plugins JS File -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.hoverIntent.min.js"></script>
    <script src="assets/js/jquery.waypoints.min.js"></script>
    <script src="assets/js/superfish.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/wNumb.js"></script>
    <script src="assets/js/bootstrap-input-spinner.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/nouislider.min.js"></script>
    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
</body>



</html>