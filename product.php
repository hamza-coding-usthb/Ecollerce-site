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
    <meta name="apple-mobile-web-app-title" content="Ouali">
    <meta name="application-name" content="Ouali">
    <meta name="msapplication-TileColor" content="#cc9966">
    <meta name="msapplication-config" content="assets/images/icons/browserconfig.xml">
    <meta name="theme-color" content="#ffffff">
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/plugins/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="assets/css/plugins/magnific-popup/magnific-popup.css">
    <!-- Main CSS File -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/plugins/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="assets/css/plugins/magnific-popup/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/plugins/nouislider/nouislider.css">
    <link rel="stylesheet" href="assets/css/skins/skin-demo-5.css">
    <link rel="stylesheet" href="assets/css/demos/demo-5.css">
    <link rel="stylesheet" href="assets/css/demos/demo-155.css">
    <style>
        .navbar-nav-crev {
          width: calc(100% - 80px);
          left: 40px;
          top: 30px;
          background: rgba(255, 255, 255, 0.05);
          border: 1px solid rgba(255, 255, 255, 0.4);
          border-radius: 40px;
          backdrop-filter: blur(6px);
          min-height: auto;
          
        }
                      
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

        
            #preloader {
  background-color: #fff;
  padding: 0;
  margin: 0;
  height: 100%;
  position: fixed;
  z-index: 99999;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center; }
  #preloader .lds-ripple {
    display: inline-block;
    position: relative;
    width: 80px;
    height: 80px; }
  #preloader .lds-ripple div {
    position: absolute;
    border: 4px solid #fd7e14;
    opacity: 1;
    border-radius: 50%;
    animation: lds-ripple 1s cubic-bezier(0, 0.2, 0.8, 1) infinite; }
  #preloader .lds-ripple div:nth-child(2) {
    animation-delay: -0.5s; }
@keyframes lds-ripple {
  0% {
    top: 36px;
    left: 36px;
    width: 0;
    height: 0;
    opacity: 1; }
  100% {
    top: 0px;
    left: 0px;
    width: 72px;
    height: 72px;
    opacity: 0; } 
}

   
            </style>
</head>

<body style="background-color: #1a1a1a;">
<div id="preloader" style="background-color:#161717;">
		<div class="lds-ripple">
			<div></div>
			<div></div>
		</div>
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
       
        setTimeout(function () {
            const preloader = document.querySelector("#preloader"); 
            const content = document.querySelector(".page-wrapper");

            preloader.style.transition = "opacity 1s ease-in-out";
            content.style.transition = "opacity 1s ease-in-out";
            preloader.addEventListener("transitionend", function () {
               preloader.style.display = "none";     
    });
            preloader.style.opacity = 0;
            content.style.opacity = 1;

        }, 650); 
    });
</script>
    <div class="page-wrapper">
    <?php include_once 'header.php';  ?> 
<br><br><br><br>
        <main class="main" style="background-color: #1a1a1a;">
            <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
                <br><br>
                <div class="container d-flex align-items-center">
                    <br><br><br>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html" style="color: #fff;font-size: 18px;">Acceuil</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #c96;font-size: 18px;">Detail produit</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
                <div class="container">
                    <div class="product-details-top">
                        <div class="row">
                             <div class="col-md-7">
                                <div class="product-gallery product-gallery-vertical">
                                <?php
                                                                        $req100000=$bdd->prepare("Select * from produit where id=".$_GET['dns']);
                                                                        $req100000->execute();
                                                                        
                                                                        $dns81000= $req100000->fetch()

                                        ?>
                                    <div class="row">
                                        <figure class="product-main-image">
                                            <img id="product-zoom" src="assets/images/ecomproject/<?php echo $dns81000[9]?>" data-zoom-image="assets/images/ecomproject/<?php echo $dns81000[9]?>" alt="product image">

                                            <a href="#" id="btn-product-gallery" class="btn-product-gallery">
                                                <i class="icon-arrows"></i>
                                            </a>
                                        </figure><!-- End .product-main-image -->

                                        <div id="product-zoom-gallery"  class="product-image-gallery">
                                            <a class="product-gallery-item active" href="#" data-image="assets/images/ecomproject/<?php echo $dns81000[9]?>" data-zoom-image="assets/images/ecomproject/<?php echo $dns81000[9]?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns81000[9]?>" alt="product side">
                                            </a>

                                            <a  class="product-gallery-item active" href="#" data-image="assets/images/ecomproject/<?php echo $dns81000[10]?>" data-zoom-image="assets/images/ecomproject/<?php echo $dns81000[10]?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns81000[10]?>" alt="product cross">
                                            </a>

                                            <a class="product-gallery-item active" href="#" data-image="assets/images/ecomproject/<?php echo $dns81000[11]?>" data-zoom-image="assets/images/ecomproject/<?php echo $dns81000[11]?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns81000[11]?>" alt="product with model">
                                            </a>

                                            <a class="product-gallery-item active" href="#" data-image="assets/images/ecomproject/<?php echo $dns81000[12]?>" data-zoom-image="assets/images/ecomproject/<?php echo $dns81000[12]?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns81000[12]?>" alt="product back">
                                            </a>
                                        </div><!-- End .product-image-gallery -->
                                    </div><!-- End .row -->
                                </div><!-- End .product-gallery -->
                            </div><!-- End .col-md-6 -->
                            <div class="col-md-5">
                                <div class="product-details">
                                <h1 class="product-title" style="color: #fff;">                                        
                                <?php
                                                                    $req12 = $bdd->prepare("SELECT * FROM marque WHERE id IN (SELECT id_marque FROM produit WHERE id = :dns)");
                                                                    $req12->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                                    $req12->execute();
                                                                        
                                                                          while(($dns812= $req12->fetch()) )
                                                                          {
                                                                            echo $dns812[1];
                                                                            $marque=$dns812[1];
                                                                          }
                                        ?>
                                        </h1><!-- End .product-title -->
                                    <h1 class="product-title" style="color: #fff;font-size:30px;margin-bottom:3.2rem;">                               
                                     <?php
                                                                        $req1=$bdd->prepare("Select * from produit where id=".$_GET['dns']);
                                                                        $req1->execute();
                                                                        
                                                                          while(($dns81= $req1->fetch()) )
                                                                          {
                                                                            echo $dns81[1];
                                                                            $prodid=$_GET['dns'];
                                                                            $libelleprod=$dns81[1];
                                                                            $prixprod=$dns81[3];
                                                                            $imgprod=$dns81[9];
                                                                            $categ="1";
                                                                            $desc=$dns81[21];
                                                                            
                                                                          }
                                        ?>
                                        </h1><!-- End .product-title -->
                                    
                                     <?php
                                                                                                                                           
                                                                        $req012 = $bdd->prepare("SELECT * FROM produit WHERE id = :dns");
                                                                        $req012->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                                        $req012->execute();                  
                                                                          while(($dns0801= $req012->fetch()) )
                                                                          {
                                                                            ?>
                                                                                                                    <?php if($dns0801[15]==0) {?>
                                                            <div class="product-price">
                                                                <span class="new-price" style="color: #c96;"><?php echo $dns0801[3]; ?> DA</span>
                                                            </div>
                                                    <?php } else { ?>
                                                            <div class="product-price">
                                                                <span class="new-price" style="color: #c96;"><?php echo $dns0801[16]; ?> DA</span>
                                                                <span class="old-price" > <?php echo $dns0801[3]; ?>DA</span>
                                                            </div>
                                                        <?php }?>
                                     <?php }?>
                                        
                                    <!-- End .product-price -->

                                    <div class="ratings-container">
                                        <div class="ratings" style="font-size:22px;">
                                            <div class="ratings-val" style="width: 80%;font-size:22px;"></div><!-- End .ratings-val -->
                                        </div><!-- End .ratings -->
                                        <a class="ratings-text" href="#product-review-link" id="review-link" style="font-size:15px;margin-top:3px;">( <span id="review-count"></span> Avis )</a>

<script>
  // Function to generate a random number
  function getRandomNumber(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
  }

  // Update the review count with a random number
  function updateReviewCount() {
    var randomNumber = getRandomNumber(1, 3000); // Change the range as needed
    document.getElementById('review-count').innerText = randomNumber;
  }

  // Call the function initially and update the count every few seconds (for example)
  updateReviewCount(); // Initial update

  // Update the count at regular intervals (every 5 seconds in this example)
  setInterval(updateReviewCount, 180000); // Change the interval as needed
</script>

                                    </div><!-- End .rating-container -->

                                    <div class="product-content">
                                        <p style="color: #ddd;"><?php echo $desc; ?></p>
                                    </div><!-- End .product-content -->

                                    <div class="details-filter-row details-row-size">

                                        <label for="qty" style="color: #fff;width:75px;">Quantité :</label>
                                        <div class="product-details-quantity">
                                            <input type="number" id="btn_qte" class="form-control" value="1" min="1" max="10" step="1" data-decimals="0" required>
                                        </div>
                                    </div><!-- End .details-filter-row -->

                                    <div class="product-details-action">
                                       <a href="#" class="btn btn-outline-primary-2 btn-order btn-block" id="buttonadd" data-id="<?php echo $prodid; ?>" data-libelle="<?php echo $libelleprod; ?>" data-prix="<?php echo $prixprod; ?>" data-img="<?php echo $imgprod; ?>" data-qte="" data-categ="<?php echo $categ; ?>"><span>Add to cart</span></a>
                                       <script>
$(document).ready(function () {
    // Initial value from #btn_qte
    var qteValue = $('#btn_qte').val();
    $('#buttonadd').attr('data-qte', qteValue);

    // Listen for input changes on #btn_qte
    $('#btn_qte').on('input', function () {
        // Update data-qte whenever #btn_qte value changes
        var newQteValue = $(this).val();
        $('#buttonadd').attr('data-qte', newQteValue);
    });
});

                                       </script>
                                       <script>
$(document).ready(function() {
    $('#buttonadd').on('click', function(e) {
        e.preventDefault();
        
        var idProduit = $(this).data('id');
        var libelleProduit = $(this).data('libelle');
        var prixProduit = $(this).data('prix');
        var imgProduit = $(this).data('img');
        var qntit = $(this).data('qte');
        var categ = $(this).data('categ');

        $.ajax({
            type: 'POST',
            url: 'ajouter_au_pannier2.php', // Nom de votre script PHP de gestion du panier
            data: {
                idProduit: idProduit,
                libelleProduit: libelleProduit,
                prixProduit: prixProduit,
                imgProduit: imgProduit,
                quantite:qntit,
                categorie : categ
            },
            success: function(response) {
                location.reload();
            },

        });
    });
});
</script>
                                    </div><!-- End .product-details-action -->

                                    <div class="product-details-footer">
                                        <div class="product-cat">
                                            <span style="color: #fff;">Catégorie :</span>
                                            <a href="#" style="color: #c96;">
                                            <?php
                                                                                                                                           
                                                                        $req12 = $bdd->prepare("SELECT * FROM genre WHERE id IN (SELECT id_genre FROM produit WHERE id = :dns)");
                                                                        $req12->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                                        $req12->execute();                  
                                                                          while(($dns801= $req12->fetch()) )
                                                                          {
                                                                            echo $dns801[1];
                                                                            $genre=$dns801[1];
                                                                          }
                                        ?>
                                            </a>
                                        </div><!-- End .product-cat -->

                                        <div class="social-icons social-icons-sm">
                                            <span class="social-label" style="color:#fff;">Share :</span>
                                            <a href="#" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f" style="color:#fff;"></i></a>
                                            <a href="#" class="social-icon" title="Twitter" target="_blank"><i class="icon-twitter"style="color:#fff;"></i></a>
                                            <a href="#" class="social-icon" title="Instagram" target="_blank"><i class="icon-instagram"style="color:#fff;"></i></a>
                                            <a href="#" class="social-icon" title="Pinterest" target="_blank"><i class="icon-pinterest"style="color:#fff;"></i></a>
                                        </div>
                                    </div><!-- End .product-details-footer -->
                                </div><!-- End .product-details -->
                            </div><!-- End .col-md-6 -->
                        </div><!-- End .row -->
                    </div><!-- End .product-details-top -->
                    <?php
                                                                    $req12 = $bdd->prepare("SELECT * FROM couleur WHERE id IN (SELECT idcouleur FROM produit WHERE id = :dns)");
                                                                    $req12->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                                    $req12->execute();
                                                                        
                                                                          while(($dns812= $req12->fetch()) )
                                                                          {
                                                                            
                                                                            $couleur=$dns812[1];
                                                                          }
                                        ?>
                                                            <?php
                                                                    $req12 = $bdd->prepare("SELECT * FROM type_materiaux WHERE id IN (SELECT id_materiaux FROM produit WHERE id = :dns)");
                                                                    $req12->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                                    $req12->execute();
                                                                        
                                                                          while(($dns812= $req12->fetch()) )
                                                                          {
                                                                            
                                                                            $materiaux=$dns812[1];
                                                                          }
                                        ?>
                                                                                                    <?php
                                                                    $req12 = $bdd->prepare("SELECT adaptable_vue FROM produit WHERE id = :dns");
                                                                    $req12->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                                    $req12->execute();
                                                                        
                                                                          while(($dns812= $req12->fetch()) )
                                                                          {
                                                                            
                                                                            $adaptable=$dns812[0];
                                                                          }
                                        ?>
                    <div class="product-details-tab">
                        <ul class="nav nav-pills justify-content-center" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="product-desc-link" data-toggle="tab" href="#product-desc-tab" role="tab" aria-controls="product-desc-tab" aria-selected="true">Détails</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="product-info-link" data-toggle="tab" href="#product-info-tab" role="tab" aria-controls="product-info-tab" aria-selected="false">Caractéristiques techniques</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="product-shipping-link" data-toggle="tab" href="#product-shipping-tab" role="tab" aria-controls="product-shipping-tab" aria-selected="false">livraison</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="product-review-link" data-toggle="tab" href="#product-review-tab" role="tab" aria-controls="product-review-tab" aria-selected="false">Taille de la monture</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="product-desc-tab" role="tabpanel" aria-labelledby="product-desc-link">
                                <div class="product-desc-content">
                                    <h3 style="color: #fff;">Information sur la monture</h3>
                                    <?php
                                                                                                                                           
                                                                                                                                           $req12 = $bdd->prepare("SELECT * FROM form WHERE id IN (SELECT idform FROM produit WHERE id = :dns)");
                                                                                                                                           $req12->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                                                                                                           $req12->execute();                  
                                                                                                                                             while(($dns801= $req12->fetch()) )
                                                                                                                                             {
                                                                                                                                              
                                                                                                                                               $form=$dns801[1];
                                                                                                                                             }
                                                                                                           ?>
                                    <?php
                                                                                                                                           
                                        $req1002 = $bdd->prepare("SELECT * FROM produit WHERE id = :dns");
                                        $req1002->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                        $req1002->execute();                  
                                        while(($dns80201= $req1002->fetch()) )
                                       {
                                        $type_menture=$dns80201[13];
                                        
                                       }
                                    ?>
                                    <p style="color: #ddd;font-size:18px;">ecomproject de <?php if($type_menture==0)echo "vue";else echo "soleil"; ?> <?php echo $marque; ?>  de form <?php echo $form; ?> pour <?php echo $genre; ?>.</p>


                                    
                                </div><!-- End .product-desc-content -->
                            </div><!-- .End .tab-pane -->
                            <div class="tab-pane fade" id="product-info-tab" role="tabpanel" aria-labelledby="product-info-link">
                            <div class="reviews">
                                    <div class="review col-md-6">
                                        <div class="row no-gutters">
                                            <div class="col-auto">
                                                <h4><a style="color:#fff;">Forme de la monture</a></h4>
                                            </div><!-- End .col -->
                                            <div class="col">
                                                <h4><?php echo $form; ?></h4>
                                            </div><!-- End .col-auto -->
                                        </div><!-- End .row -->
                                    </div><!-- End .review -->

                                    <div class="review col-md-6">
                                        <div class="row no-gutters">
                                            <div class="col-auto">
                                                <h4><a style="color:#fff;">Adaptable à la vue</a></h4>
                                            </div><!-- End .col -->
                                            <div class="col">
                                                <h4><?php if($adaptable==0)echo "non";else echo "oui"; ?></h4>
                                            </div><!-- End .col-auto -->
                                        </div><!-- End .row -->
                                    </div><!-- End .review -->

                                    <div class="review col-md-6">
                                        <div class="row no-gutters">
                                            <div class="col-auto">
                                                <h4><a style="color:#fff;">Genre</a></h4>
                                            </div><!-- End .col -->
                                            <div class="col">
                                                <h4><?php echo $genre; ?></h4>
                                            </div><!-- End .col-auto -->
                                        </div><!-- End .row -->
                                    </div><!-- End .review -->

                                    <div class="review col-md-6">
                                        <div class="row no-gutters">
                                            <div class="col-auto">
                                                <h4><a style="color:#fff;">Couleur</a></h4>
                                            </div><!-- End .col -->
                                            <div class="col">
                                                <h4><?php echo $couleur; ?></h4>
                                            </div><!-- End .col-auto -->
                                        </div><!-- End .row -->
                                    </div><!-- End .review -->

                                    <div class="review col-md-6">
                                        <div class="row no-gutters">
                                            <div class="col-auto">
                                                <h4><a style="color:#fff;">Materiau de la monture</a></h4>
                                            </div><!-- End .col -->
                                            <div class="col">
                                                <h4><?php echo $materiaux; ?></h4>
                                            </div><!-- End .col-auto -->
                                        </div><!-- End .row -->
                                    </div><!-- End .review -->

                                </div>
                            </div><!-- .End .tab-pane -->
                            <style>
                                .reviews123 {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
}

.review-item123 {
    flex-basis: calc(20% - 10px); /* Pour afficher 5 éléments sur une ligne avec un espace de 10px entre eux */
    margin-bottom: 20px; /* Espacement vertical entre les éléments */
    text-align: center;
    
}

.review-image123 img {
    max-width: 100%; /* Assurez-vous que les images ne dépassent pas leur conteneur */
    height: auto;
}

.review-text123 {
    margin-top: 10px; /* Espacement entre le texte et l'image */
}

@media (max-width: 768px) {
    .review-item123 {
        flex-basis: calc(33.33% - 10px); /* Pour afficher 3 éléments par ligne sur les écrans plus petits */
    }
}

@media (max-width: 480px) {
    .review-item {
        flex-basis: calc(50% - 10px); /* Pour afficher 2 éléments par ligne sur les écrans encore plus petits */
    }
}

                            </style>
                                                                <?php
                                                                                                                                           
                                                                                                                                           $req1002 = $bdd->prepare("SELECT * FROM produit WHERE id = :dns");
                                                                                                                                           $req1002->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                                                                                                           $req1002->execute();   

                                                                                                                                           $dns80201= $req1002->fetch()
                                                                                                                                          
                                                                                                                                       ?>
                            <div class="tab-pane fade" id="product-shipping-tab" role="tabpanel" aria-labelledby="product-shipping-link">
                                <div class="product-desc-content">
                                    <h3 style="color:#fff;">livraison disponible</h3>
                                    <p>La livraison de produits optiques est désormais disponible dans les 58 wilayas grâce à nos services. Nous, en tant qu'opticiens modernes, avons étendu notre portée pour répondre aux besoins visuels des personnes à travers tout le pays. Cette accessibilité accrue à nos magasins d'optique et à nos services de livraison renforce la satisfaction de nos clients et leur capacité à prendre soin de leur santé visuelle, où qu'ils se trouvent en Algérie.</div><!-- End .product-desc-content -->
                            </div><!-- .End .tab-pane -->
                            <div class="tab-pane fade" id="product-review-tab" role="tabpanel" aria-labelledby="product-review-link">
                            <div class="reviews123">
                                <div class="review-item123">
                                     <div class="review-text123">
                                        <p style="color:#fff">Largeur du pont</p>
                                        
                                    </div>
                                    <div class="review-image123">
                                        <img src="assets/images/ecomproject/taille1.png" alt="Image 1">
                                    </div>
                                    <div class="review-text123">
                                       
                                        <p style="color:#fff"><?php echo $dns80201[24]." mm"; ?></p>
                                    </div>
                                </div>
                                
                               

                                <div class="review-item123 ">

                                    <div class="review-text123" style="margin-bottom:16px;">
                                        <p style="color:#fff">Largeur du verre</p>
                                      
                                    </div>
                                    <div class="review-image123">
                                        <img src="assets/images/ecomproject/taille3.png" alt="Image 2">
                                    </div>
                                    <div class="review-text123">
                                      
                                        <p style="color:#fff"><?php echo $dns80201[26]." mm"; ?></p>
                                    </div>
                                </div>

                                <div class="review-item123 ">
                                    <div class="review-text123">
                                        <p style="color:#fff">Longueur de la branche</p>
                                        
                                    </div>
                                    <div class="review-image123">
                                        <img src="assets/images/ecomproject/taille4.png" alt="Image 2">
                                    </div>
                                    <div class="review-text123">
                                    
                                        <p style="color:#fff"><?php echo $dns80201[27]." mm"; ?></p>
                                    </div>
                                </div>

                               

    <!-- Répétez les deux blocs ci-dessus pour les images 3 à 5 -->
</div><!-- End .reviews -->

                            </div><!-- .End .tab-pane -->
                        </div><!-- End .tab-content -->
                    </div><!-- End .product-details-tab -->

                    <h2 class="title text-center mb-4" style="color: #fff;">Vous pourriez aimer aussi</h2><!-- End .title text-center -->

                    <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                        data-owl-options='{
                            "nav": false, 
                            "dots": true,
                            "margin": 20,
                            "loop": false,
                            "responsive": {
                                "0": {
                                    "items":1
                                },
                                "480": {
                                    "items":2
                                },
                                "768": {
                                    "items":3
                                },
                                "992": {
                                    "items":4
                                },
                                "1200": {
                                    "items":4,
                                    "nav": true,
                                    "dots": false
                                }
                            }
                        }'>
                        <?php
                                                    $req = $bdd->prepare("SELECT * FROM produit WHERE type_menture = :cat AND id <> :dns");
                                                    $req->bindParam(':cat', $_GET['cat'], PDO::PARAM_STR);
                                                    $req->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                    $req->execute();

                                                                        
                                                                          while(($dns8= $req->fetch()) )
                                                                          {
            ?>
                                                       <div class="product"  style="background-color: #1d1d1d;">
                                    <figure class="product-media">
                                        <span class="product-label label-new" style="color:black;background-color:#fff;"><?php echo $dns8[23];?></span>
                                        <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>">
                                            <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="Product image" class="product-image">
                                            <img src="assets/images/ecomproject/<?php echo $dns8[10];?>" alt="Product image" class="product-image-hover">
                                        </a>
                                        <div class="product-action product-action-dark">
                                        <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jk".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[3]; ?>" data-img="<?php echo $dns8[9]; ?>" data-categ="<?php echo $categ; ?>"><span>Add to cart</span></a>
                                      <script>
$(document).ready(function() {
    $('#<?php echo "jk".$dns8[0]; ?>').on('click', function(e) {
        e.preventDefault();
        var idProduit = $(this).data('id');
        var libelleProduit = $(this).data('libelle');
        var prixProduit = $(this).data('prix');
        var imgProduit = $(this).data('img');
        var categ = $(this).data('categ');
        

        $.ajax({
            type: 'POST',
            url: 'ajouter_au_panier.php', 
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
                                    <div class="product-body" style="background-color: #1d1d1d;">
                                        <h3 class="product-title"><a href="product.php?dns=<?php echo $dns8[0];?>" style="color: #fff;font-size: 20px;">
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
                                            <a href="product.php?dns=<?php echo $dns8[0];?>" style="color: #ddd;font-size: 14px;"><?php echo $dns8[1];?></a>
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
                                                <a href="product.php?dns=<?php echo $dns8[0];?>" class="active">
                                                    <img src="assets/images/ecomproject/<?php echo $dns8[11];?>" alt="product desc">
                                                </a>
                                                <a href="product.php?dns=<?php echo $dns8[0];?>">
                                                    <img src="assets/images/ecomproject/<?php echo $dns8[12];?>" alt="product desc">
                                                </a>
            
                                                <a href="product.php?dns=<?php echo $dns8[0];?>">
                                                    <img src="assets/images/ecomproject/<?php echo $dns8[10];?>" alt="product desc">
                                                </a>
                                        </div>
                                    </div>

                                </div><!-- End .product -->
                        <?php }?>
                    </div><!-- End .owl-carousel -->
                </div><!-- End .container -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->

       
        
        <?php include_once 'footer.php'; ?>
    </div><!-- End .page-wrapper -->
    <button id="scroll-top" title="Back to Top" style="border-radius: 25px"><i class="icon-arrow-up" style="color: #1d1d1d;"></i></button>
    

    <?php include_once 'mobile-nav.php'; ?>
    <!-- Plugins JS File -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.hoverIntent.min.js"></script>
    <script src="assets/js/jquery.waypoints.min.js"></script>
    <script src="assets/js/superfish.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/bootstrap-input-spinner.js"></script>
    <script src="assets/js/jquery.elevateZoom.min.js"></script>
    <script src="assets/js/bootstrap-input-spinner.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
</body>



</html>