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

<body style="background-color:#f0f0f0;">

    <div class="page-wrapper">
    <?php include_once 'header.php';  ?> 
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Remove the "show" class from the dropdown menu
            var dropdownMenu = document.querySelector("#showandhide");
            dropdownMenu.classList.remove("show");
        });
    </script>
    <div class="page-header text-center" style="background-image: url('assets/images/page-header-bg.jpg')">
    <div class="container">
        <h1 class="page-title">Details<span>Shop</span></h1>
    </div><!-- End .container -->
</div>
        <main class="main" >
            <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
                <br><br>
                <div class="container d-flex align-items-center">
                    <br><br><br>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" style="font-size: 18px;">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #c96;font-size: 18px;">Product Details</li>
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
                                                                        $req100000=$bdd->prepare("Select * from electronique where id=".$_GET['dns']);
                                                                        $req100000->execute();
                                                                        
                                                                        $dns81000= $req100000->fetch()

                                        ?>
                                    <div class="row">
                                        <figure class="product-main-image">
                                            <img id="product-zoom" src="assets/images/ecomproject/<?php echo $dns81000[6]?>" data-zoom-image="assets/images/ecomproject/<?php echo $dns81000[6]?>" alt="product image">

                                            <a href="#" id="btn-product-gallery" class="btn-product-gallery">
                                                <i class="icon-arrows"></i>
                                            </a>
                                        </figure><!-- End .product-main-image -->

                                        <div id="product-zoom-gallery"  class="product-image-gallery">
                                            <a class="product-gallery-item active" href="#" data-image="assets/images/ecomproject/<?php echo $dns81000[6]?>" data-zoom-image="assets/images/ecomproject/<?php echo $dns81000[6]?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns81000[6]?>" alt="product side">
                                            </a>

                                            <a  class="product-gallery-item active" href="#" data-image="assets/images/ecomproject/<?php echo $dns81000[7]?>" data-zoom-image="assets/images/ecomproject/<?php echo $dns81000[7]?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns81000[7]?>" alt="product cross">
                                            </a>

                                            <a class="product-gallery-item active" href="#" data-image="assets/images/ecomproject/<?php echo $dns81000[8]?>" data-zoom-image="assets/images/ecomproject/<?php echo $dns81000[8]?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns81000[8]?>" alt="product with model">
                                            </a>

                                            <a class="product-gallery-item active" href="#" data-image="assets/images/ecomproject/<?php echo $dns81000[9]?>" data-zoom-image="assets/images/ecomproject/<?php echo $dns81000[9]?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns81000[9]?>" alt="product back">
                                            </a>
                                        </div><!-- End .product-image-gallery -->
                                    </div><!-- End .row -->
                                </div><!-- End .product-gallery -->
                            </div><!-- End .col-md-6 -->
                            <div class="col-md-5">
                                <div class="product-details">
                                <h1 class="product-title" style="color:#000">                                        
                                <?php
                                                                    $req12 = $bdd->prepare("SELECT * FROM marque_electro WHERE id IN (SELECT id_marque FROM electronique WHERE id = :dns)");
                                                                    $req12->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                                    $req12->execute();
                                                                        
                                                                          while(($dns812= $req12->fetch()) )
                                                                          {
                                                                            echo $dns812[1];
                                                                            $marque=$dns812[1];
                                                                          }
                                        ?>
                                        </h1><!-- End .product-title -->
                                    <h1 class="product-title" style="font-size:30px;margin-bottom:3.2rem;color:#000">                               
                                     <?php
                                                                        $req1=$bdd->prepare("Select * from electronique where id=".$_GET['dns']);
                                                                        $req1->execute();
                                                                        
                                                                          while(($dns81= $req1->fetch()) )
                                                                          {
                                                                            echo $dns81[2];
                                                                            $prodid=$_GET['dns'];
                                                                            $libelleprod=$dns81[1];
                                                                            $prixprod=$dns81[5];
                                                                            $imgprod=$dns81[6];
                                                                            $categ="6";
                                                                            $desc=$dns81[12];
                                                                            $adinfo = htmlspecialchars_decode($dns81[15], ENT_QUOTES);

                                                                            
                                                                          }
                                        ?>
                                        </h1><!-- End .product-title -->
                                    
                                     <?php
                                                                                                                                           
                                                                        $req012 = $bdd->prepare("SELECT * FROM electronique WHERE id = :dns");
                                                                        $req012->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                                        $req012->execute();                  
                                                                          while(($dns0801= $req012->fetch()) )
                                                                          {
                                                                            ?>
                                                                                                                    <?php if($dns0801[10]==0) {?>
                                                            <div class="product-price">
                                                                <span class="new-price" style="color: #c96;"><?php echo $dns0801[5]; ?> DA</span>
                                                            </div>
                                                    <?php } else { ?>
                                                            <div class="product-price">
                                                                <span class="new-price" style="color: #c96;"><?php echo $dns0801[11]; ?> DA</span>
                                                                <span class="old-price" > <?php echo $dns0801[5]; ?>DA</span>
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
    var randomNumber = getRandomNumber(1, 10); // Change the range as needed
    document.getElementById('review-count').innerText = randomNumber;
  }

  // Call the function initially and update the count every few seconds (for example)
  updateReviewCount(); // Initial update

  // Update the count at regular intervals (every 5 seconds in this example)
  setInterval(updateReviewCount, 180000); // Change the interval as needed
</script>

                                    </div><!-- End .rating-container -->

                                    <div class="product-content">
                                        <p style="color: #000;"><?php echo $desc; ?></p>
                                    </div><!-- End .product-content -->

                                    <div class="details-filter-row details-row-size">

                                        <label for="qty" style="width:75px;">Quantité :</label>
                                        <div class="product-details-quantity">
                                            <input type="number" id="btn_qte" class="form-control" value="1" min="1" max="10" step="1" data-decimals="0" required>
                                        </div>
                                    </div><!-- End .details-filter-row -->

                                    <div class="product-details-action">
                                       <a href="#" style="color:#000;" class="btn btn-outline-primary-2 btn-order btn-block" id="buttonadd" data-id="<?php echo $prodid; ?>" data-libelle="<?php echo $libelleprod; ?>" data-prix="<?php echo $prixprod; ?>" data-img="<?php echo $imgprod; ?>" data-qte="" data-categ="<?php echo $categ; ?>"><span>Add to cart</span></a>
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
                                            <span >Catégorie :</span>
                                            <a href="#" style="color: #c96;">
                                            <?php
                                                                                                                                           
                                                                        $req12 = $bdd->prepare("SELECT * FROM categori_electro WHERE id IN (SELECT id_categg FROM electronique WHERE id = :dns)");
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
                                            <span class="social-label" >Share :</span>
                                            <a href="#" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f" ></i></a>
                                            <a href="#" class="social-icon" title="Twitter" target="_blank"><i class="icon-twitter"></i></a>
                                            <a href="#" class="social-icon" title="Instagram" target="_blank"><i class="icon-instagram"></i></a>
                                            <a href="#" class="social-icon" title="Pinterest" target="_blank"><i class="icon-pinterest"></i></a>
                                        </div>
                                    </div><!-- End .product-details-footer -->
                                </div><!-- End .product-details -->
                            </div><!-- End .col-md-6 -->
                        </div><!-- End .row -->
                    </div><!-- End .product-details-top -->
                    <?php
                                                                    $req12 = $bdd->prepare("SELECT * FROM marque_electro WHERE id IN (SELECT id_marque FROM electronique WHERE id = :dns)");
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
            <a class="nav-link active" id="product-desc-link" data-toggle="tab" href="#product-desc-tab" role="tab" aria-controls="product-desc-tab" aria-selected="true">Additional information</a>
        </li>
       
        <li class="nav-item">
            <a class="nav-link" id="product-shipping-link" data-toggle="tab" href="#product-shipping-tab" role="tab" aria-controls="product-shipping-tab" aria-selected="false">Shipping &amp; Returns</a>
        </li>
       
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="product-desc-tab" role="tabpanel" aria-labelledby="product-desc-link">
            <div class="product-desc-content" >
                <?php echo $adinfo;?>
            </div><!-- End .product-desc-content -->
        </div><!-- .End .tab-pane -->
        
        <div class="tab-pane fade" id="product-shipping-tab" role="tabpanel" aria-labelledby="product-shipping-link">
            <div class="product-desc-content">
                <h3>Delivery &amp; returns</h3>
                <p>We deliver to over 100 countries around the world. For full details of the delivery options we offer<br>
                    We hope you’ll love every purchase, but if you ever need to return an item you can do so within a month of receipt. For full details of how to make a return</p>
            </div><!-- End .product-desc-content -->
        </div><!-- .End .tab-pane -->
        
    </div><!-- End .tab-content -->
</div>

                    <h2 class="title text-center mb-4" >Vous pourriez aimer aussi</h2><!-- End .title text-center -->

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
                                                    
                                                    $req = $bdd->prepare("SELECT * FROM electronique WHERE id_typeeee = :cat  and  id <> :dns");
                                                    $req->bindParam(':cat', $_GET['cat'], PDO::PARAM_STR);
                                                    $req->bindParam(':dns', $_GET['dns'], PDO::PARAM_INT);
                                                    $req->execute();

                                                                        
                                                                          while(($dns8= $req->fetch()) )
                                                                          {
            ?>
                                                       <div class="product"  >
                                    <figure class="product-media">
                                        <span class="product-label label-new"><?php echo $dns8[13];?></span>
                                        <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                            <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                            <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="Product image" class="product-image-hover">
                                        </a>
                                        <div class="product-action product-action-dark">
                                        <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jk".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[5]; ?>" data-img="<?php echo $dns8[6]; ?>" data-categ="<?php echo $categ; ?>"><span>Add to cart</span></a>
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
                                    <div class="product-body" >
                                        <h3 class="product-title" style="color:#000"><a href="product.php?dns=<?php echo $dns8[0];?>" style="font-size: 20px;">
                                        <?php
                                                                        $req1=$bdd->prepare("Select * from marque_electro where id=".$dns8[4]);
                                                                        $req1->execute();
                                                                        
                                                                          while(($dns81= $req1->fetch()) )
                                                                          {
                                                                            echo $dns81[1];
                                                                          }
                                        ?>
                                        </a></h3>
                                        <div class="product-cat" style="margin-top:6px;">
                                            <a href="product.php?dns=<?php echo $dns8[0];?>" style="color: #ddd;font-size: 14px;"><?php echo $dns8[2];?></a>
                                        </div><!-- End .product-cat -->
                                        <?php if($dns8[10]==0) {?>
                                            <div class="product-price">
                                                <span class="new-price" style="color: #c96;"><?php echo $dns8[5]; ?> DA</span>
                                            </div>
                                       <?php } else { ?>
                                            <div class="product-price">
                                                <span class="new-price" style="color: #c96;"><?php echo $dns8[11]; ?> DA</span>
                                                <span class="old-price"> <?php echo $dns8[5]; ?>DA</span>
                                            </div>
                                        <?php }?>
                                        <div class="product-nav product-nav-thumbs">
                                                <a href="product.php?dns=<?php echo $dns8[0];?>" class="active">
                                                    <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="product desc">
                                                </a>
                                                <a href="product.php?dns=<?php echo $dns8[0];?>">
                                                    <img src="assets/images/ecomproject/<?php echo $dns8[8];?>" alt="product desc">
                                                </a>
            
                                                <a href="product.php?dns=<?php echo $dns8[0];?>">
                                                    <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="product desc">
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
    <button id="scroll-top" title="Back to Top" style="border-radius: 25px"><i class="icon-arrow-up" ></i></button>
    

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