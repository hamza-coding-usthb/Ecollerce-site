<?php

session_start();
include_once 'fonction.php';
$bdd=bdd();
if (isset($_POST['okcommande'])) {

    $nom= $_POST['nom'];
    $prenom= $_POST['prenom'];
    $adresse= $_POST['adresse'];
    $wilaya= $_POST['wilaya'];
    $telephone= $_POST['telephone'];
    $codepostal= $_POST['codepostal'];
    $email= $_POST['email'];
    $livraison= $_POST['livraison'];
    $descr=$_POST['descr'];
    $date=$_POST['orderDate'];

    $image1 = $_FILES['img1']['name'];
    $target = "assets/images/ecomproject/".basename($image1);
    move_uploaded_file($_FILES['img1']['tmp_name'], $target);

 
       $req3= $bdd->prepare("INSERT INTO `commander`(`id`, `nom`, `prenom`, `tel`, `wilaya`, `code_post`, `adresse`, `ordonnonce`, `livr_magaz`, `date`, `email`, `description`, `valider`)  
       VALUES (NULL,'$nom','$prenom','$telephone','$wilaya','$codepostal','$adresse','$image1','$livraison','$date','$email','$descr',0)");
       
       $req3->execute();

       $idd=0;
       $req8=$bdd->prepare("Select * from commander  order by id desc ;");
       $req8->execute();
       if($dns8= $req8->fetch())
           {
              $idd= $dns8[0];
           }
      
     

      for($i=0;$i<count($_SESSION['panier']['libelleProduit']); $i++)
      {
          
          //  insertion de la liste des produits
          
          
               $somme=0;
           

         
            $produit=$_SESSION['panier']['libelleProduit'][$i];
            $prix=$_SESSION['panier']['prixProduit'][$i];
            $qtt=$_SESSION['panier']['qteProduit'][$i];
            $totalq=  $prix*$qtt ;
           
           $req3= $bdd->prepare("INSERT INTO `liste`(`id`, `idc`,  `produit`, `prix`, `qtt`, `total`) VALUES 
           (NULL,$idd,'$produit',$prix,$qtt,$totalq)");
           $req3->execute();
           
      }
           unset($_SESSION['panier']);

           $successParam = 'success=true';
           header("Location: index.php?$successParam");
           exit;
}
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Ecommerce Projet</title>
    <meta name="keywords" content="Ecommerce Projet">
    <meta name="description" content="Ecommerce Projet">
    <meta name="author" content="p-themes">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/icons/favicon-16x16.png">
    <link rel="manifest" href="assets/images/icons/site.html">
    <link rel="mask-icon" href="assets/images/icons/safari-pinned-tab.svg" color="#666666">
    <link rel="shortcut icon" href="assets/images/icons/favicon.ico">
    
    <meta name="msapplication-TileColor" content="#cc9966">
    <meta name="msapplication-config" content="assets/images/icons/browserconfig.xml">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="assets/vendor/line-awesome/line-awesome/line-awesome/css/line-awesome.min.css">
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/plugins/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="assets/css/plugins/magnific-popup/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/plugins/jquery.countdown.css">
    <!-- Main CSS File -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/skins/skin-demo-14.css">
    <link rel="stylesheet" href="assets/css/demos/demo-14.css">
</head>

<body>
<style>


    .intro-content h3,
    .intro-content h1,
    .intro-content .intro-text,
    .intro-content .btn {
        opacity: 0;
        transform: translateX(100%);
        animation: slideInRight 3s ease forwards;
    }

    /* Define the slide-in animation */
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100%);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }



    </style>
    <div class="page-wrapper">
        <?php include_once 'header.php';  ?> 

        <main class="main">
            <div class="mb-lg-2"></div><!-- End .mb-lg-2 -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-9 col-xxl-8 offset-lg-3 offset-xxl-2">
                        <div class="intro-slider-container slider-container-ratio mb-2" >
                            <div class="intro-slider owl-carousel owl-simple owl-nav-inside" data-toggle="owl" data-owl-options='{
                                    "nav": false, 
                                    "dots": true
                                }'>
                                <div class="intro-slide">
                                    <figure class="slide-image">
                                        <picture>
                                            <source media="(max-width: 480px)" srcset="assets/images/demos/demo-14/slider/slide-1-480w.jpg">
                                            <img src="assets/images/demos/demo-14/slider/slide-1.jpg" alt="Image Desc">
                                        </picture>
                                    </figure><!-- End .slide-image -->

                                    <div class="intro-content">
                                        <h3 class="intro-subtitle">New Arrivals</h3><!-- End .h3 intro-subtitle -->
                                        <h1 class="intro-title text-white">
                                            The New Way <br>To Buy Furniture
                                        </h1><!-- End .intro-title -->

                                        <div class="intro-text text-white">
                                            Spring Collections 2019
                                        </div><!-- End .intro-text -->

                                        <a href="fourniture.php" class="btn btn-primary">
                                            <span>Discover Now</span>
                                            <i class="icon-long-arrow-right"></i>
                                        </a>
                                    </div><!-- End .intro-content -->
                                </div><!-- End .intro-slide -->

                                <div class="intro-slide">
                                    <figure class="slide-image">
                                        <picture>
                                            <source media="(max-width: 480px)" srcset="assets/images/demos/demo-14/slider/slide-2-480w.jpg">
                                            <img src="assets/images/demos/demo-14/slider/slide-2.jpg" alt="Image Desc">
                                        </picture>
                                    </figure><!-- End .slide-image -->

                                    <div class="intro-content">
                                        <h3 class="intro-subtitle">Hottest Deals</h3><!-- End .h3 intro-subtitle -->
                                        <h1 class="intro-title">
                                            <span>Wherever You Go</span> <br>DJI Mavic 2 Pro
                                        </h1><!-- End .intro-title -->

                                        <div class="intro-price">
                                            <sup>from</sup>
                                            <span>
                                                $1,948<sup>.99</sup>
                                            </span>
                                        </div><!-- End .intro-price -->

                                        <a href="electro.php" class="btn btn-primary">
                                            <span>Discover Here</span>
                                            <i class="icon-long-arrow-right"></i>
                                        </a>
                                    </div><!-- End .intro-content -->
                                </div><!-- End .intro-slide -->

                                <div class="intro-slide">
                                    <figure class="slide-image">
                                        <picture>
                                            <source media="(max-width: 480px)" srcset="assets/images/demos/demo-14/slider/slide-3-480w.jpg">
                                            <img src="assets/images/demos/demo-14/slider/slide-3.jpg" alt="Image Desc">
                                        </picture>
                                    </figure><!-- End .slide-image -->

                                    <div class="intro-content">
                                        <h3 class="intro-subtitle">Limited Quantities</h3><!-- End .h3 intro-subtitle -->
                                        <h1 class="intro-title">
                                            Refresh Your <br>Wardrobe
                                        </h1><!-- End .intro-title -->

                                        <div class="intro-text">
                                            Summer Collection 2019
                                        </div><!-- End .intro-text -->

                                        <a href="gift.php" class="btn btn-primary">
                                            <span>Discover Now</span>
                                            <i class="icon-long-arrow-right"></i>
                                        </a>
                                    </div><!-- End .intro-content -->
                                </div><!-- End .intro-slide -->
                            </div><!-- End .intro-slider owl-carousel owl-simple -->
                            
                            <span class="slider-loader"></span><!-- End .slider-loader -->
                        </div><!-- End .intro-slider-container -->
                    </div><!-- End .col-xl-9 col-xxl-10 -->
                    
                    <div class="col-xl-3 col-xxl-2 d-none d-xxl-block">
                        <div class="banner banner-overlay  banner-content-stretch ">
                            <a href="#">
                                <img src="assets/images/demos/demo-14/banners/banner-1.png" alt="Banner img desc">
                            </a>
                            <div class="banner-content text-right">
                                <div class="price text-center">
                                    <sup class="text-white">from</sup>
                                    <span class="text-white">
                                        <strong>$199</strong><sup class="text-white">,99</sup>
                                    </span>
                                </div>
                                <a href="electro.php" class="banner-link">Discover Now <i class="icon-long-arrow-right"></i></a>
                            </div><!-- End .banner-content -->
                        </div><!-- End .banner banner-overlay -->
                    </div><!-- End .col-xl-3 col-xxl-2 -->
                </div><!-- End .row -->
            </div><!-- End .container-fluid -->
            <script>
    $(document).ready(function () {
        // Initialize the Owl Carousel with custom options
        var introSlider = $(".intro-slider").owlCarousel({
            items: 1, // Number of items to display at once
            loop: true, // Infinite loop
            autoplay: true, // Autoplay the carousel
            autoplayTimeout: 6000, // Autoplay interval in milliseconds (4.5 seconds)
            nav: false, // Display navigation arrows
            dots: false, // Display pagination dots
            smartSpeed: 900, // Slower transition speed (higher value)
            onTranslated: customSlideIn, // Custom slide in animation function
            onChanged: customSlideOut, // Custom slide out animation function
        });

        // Function to add custom slide-out animation
        function customSlideOut(event) {
            var currentItem = event.item.index;
            var nextItem = event.item.index + 1;
            $(".intro-slider .owl-item")
                .eq(nextItem)
                .find(".intro-content h3, .intro-content h1, .intro-content .intro-text, .intro-content .btn")
                .addClass("custom-slide-out")
                .one("animationend", function () {
                    $(this).removeClass("custom-slide-out");
                });
        }

        // Function to add custom slide-in animation
        function customSlideIn(event) {
            var currentItem = event.item.index;
            var prevItem = event.item.index - 1;
            $(".intro-slider .owl-item")
                .eq(prevItem)
                .find(".intro-content h3, .intro-content h1, .intro-content .intro-text, .intro-content .btn")
                .addClass("custom-slide-in")
                .one("animationend", function () {
                    $(this).removeClass("custom-slide-in");
                });
        }
    });
</script>



            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-9 col-xxl-10">
                        <div class="row">
                            <div class="col-lg-12 col-xxl-4-5col">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="banner banner-overlay">
                                            <a href="gift.php">
                                                <img src="assets/images/demos/demo-14/banners/banner-2.jpg" alt="Banner img desc">
                                            </a>

                                            <div class="banner-content">
                                                <h4 class="banner-subtitle text-white d-none d-sm-block"><a href="gift.php">Hottest Deals</a></h4><!-- End .banner-subtitle -->
                                                <h3 class="banner-title text-white"><a href="gift.php">Detox And Beautify <br>For Spring <br><span>Up To  20% Off</span></a></h3><!-- End .banner-title -->
                                                <a href="gift.php" class="banner-link">Shop Now <i class="icon-long-arrow-right"></i></a>
                                            </div><!-- End .banner-content -->
                                        </div><!-- End .banner -->
                                    </div><!-- End .col-md-6 -->

                                    <div class="col-md-6">
                                        <div class="banner banner-overlay">
                                            <a href="electro.php">
                                                <img src="assets/images/demos/demo-14/banners/banner-3.png" alt="Banner img desc">
                                            </a>

                                            <div class="banner-content">
                                                <h4 class="banner-subtitle text-white d-none d-sm-block"><a href="electro.php">Deal of the Day</a></h4><!-- End .banner-subtitle -->
                                                <h3 class="banner-title text-white"><a href="electro.php">Headphones <br><span>Up To 30% Off</span></a></h3><!-- End .banner-title -->
                                                <a href="electro.php" class="banner-link">Shop Now <i class="icon-long-arrow-right"></i></a>
                                            </div><!-- End .banner-content -->
                                        </div><!-- End .banner banner-overlay -->
                                    </div><!-- End .col-md-6 -->
                                </div><!-- End .row -->
                            </div><!-- End .col-lg-3 col-xxl-4-5col -->

                            <div class="col-12 col-xxl-5col d-none d-xxl-block">
                                <div class="banner banner-overlay">
                                    <a href="fourniture.php">
                                        <img src="assets/images/demos/demo-14/banners/banner-4.jpg" alt="Banner img desc">
                                    </a>

                                    <div class="banner-content">
                                        <h4 class="banner-subtitle text-white"><a href="fourniture.php">Clearance</a></h4><!-- End .banner-subtitle -->
                                        <h3 class="banner-title text-white"><a href="fourniture.php">Seating and Tables Clearance</a></h3><!-- End .banner-title -->
                                        <a href="fourniture.php" class="banner-link">Shop Now <i class="icon-long-arrow-right"></i></a>
                                    </div><!-- End .banner-content -->
                                </div><!-- End .banner banner-overlay -->
                            </div><!-- End .col-lg-3 col-xxl-2 -->
                        </div><!-- End .row -->

                        
            <style>

.popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(9px); 
    border: 1px solid #ccc;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    display: none;
    z-index: 1001;
}

.popup-content {
    text-align: center;
}

.show-popup {
    display: block;
}
.blur-background {
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100%;
background-color: rgba(0, 0, 0, 0.5); 
backdrop-filter: blur(5px); 
display: none; 
z-index: 9999999999; 
}
                            </style>
                                <div class="blur-background" id="blurBackground"></div>
                            <div class="popup" id="popup" style="border-radius:15px;">
                                <div class="popup-content">
                                    <p style="font-family: Poppins, sans-serif;color:#fff;">Once your order is ready, we will contact you.</p><br>
                                    <button id="closePopup" class="btn btn-primary" style="background:#transparent;border:1px solid #fff;border-radius:25px;">Close</button>
                                </div>
                            </div>
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
  var closePopupButton = document.getElementById("closePopup");

  closePopupButton.addEventListener("click", function() {
    // Supprimez les paramètres que vous souhaitez en utilisant history.replaceState
    history.replaceState(null, null, window.location.pathname);

    // Vous pouvez également recharger la page pour appliquer immédiatement le changement
    // window.location.reload();
  });
});

                            </script>
                            <script>
document.addEventListener('DOMContentLoaded', function() {
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.has('success')) {
showPopup();
}
});

function showPopup() {
const popup = document.getElementById('popup');
const blurBackground = document.getElementById('blurBackground');

popup.classList.add('show-popup');
blurBackground.style.display = 'block';
}

document.getElementById('closePopup').addEventListener('click', function() {
const popup = document.getElementById('popup');
const blurBackground = document.getElementById('blurBackground');

popup.classList.remove('show-popup');
blurBackground.style.display = 'none';
});

                            </script>

                        <div class="bg-lighter trending-products">
                            <div class="heading heading-flex mb-3">
                                <div class="heading-left">
                                    <h2 class="title">Trending Today</h2><!-- End .title -->
                                </div><!-- End .heading-left -->

                               <div class="heading-right">
                                    <ul class="nav nav-pills justify-content-center" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="trending-all-link" data-toggle="tab" href="#trending-all-tab" role="tab" aria-controls="trending-all-tab" aria-selected="true">Vision Glasses</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="trending-elec-link" data-toggle="tab" href="#trending-elec-tab" role="tab" aria-controls="trending-elec-tab" aria-selected="false">Electronics</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="trending-furn-link" data-toggle="tab" href="#trending-furn-tab" role="tab" aria-controls="trending-furn-tab" aria-selected="false">Furniture</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="trending-cloth-link" data-toggle="tab" href="#trending-cloth-tab" role="tab" aria-controls="trending-cloth-tab" aria-selected="false">Clothes</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="trending-acc-link" data-toggle="tab" href="#trending-acc-tab" role="tab" aria-controls="trending-acc-tab" aria-selected="false">Accessories</a>
                                        </li>
                                    </ul>
                               </div><!-- End .heading-right -->
                            </div><!-- End .heading -->

                            <div class="tab-content tab-content-carousel">
                                <div class="tab-pane p-0 fade show active" id="trending-all-tab" role="tabpanel" aria-labelledby="trending-all-link">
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
                                                    "items":3,
                                                    "nav": true
                                                },
                                                "1600": {
                                                    "items":5,
                                                    "nav": true
                                                }
                                            }
                                        }'>


                                        <?php
                                                        $req8180=$bdd->prepare("Select * from produit  LIMIT 27");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>
                            <div class="product product-2" style="background-color: #1d1d1d;">
                            <figure class="product-media">
                                            <span class="product-label" style="color:black;background-color:#fff;"><?php echo $dns8[23];?></span>
                                            <a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="Product image" class="product-image">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[10];?>" alt="Product image" class="product-image-hover">
                                            </a>
                                            <div class="product-action product-action-transparent" style="background-color: #1d1d1d;">
                                            <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jj".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[3]; ?>" data-img="<?php echo $dns8[9]; ?>" data-categ="<?php echo "1"; ?>"><span style="color:#fff">Ajouter au panier</span></a>
                                                <script>
$(document).ready(function() {
    $('#<?php echo "jj".$dns8[0]; ?>').on('click', function(e) {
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
            
                                <div class="product-body" style="background-color: #1d1d1d;margin-top:10px;margin-left:15px;">
                                            <h3 class="product-title"><a href="product.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="color: #fff;font-size: 20px;">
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
                                        </div><!-- End .product-body -->
                            </div><!-- End .product -->

                            <?php }?> 
                                    </div><!-- End .owl-carousel -->
                                </div><!-- .End .tab-pane -->
                                <div class="tab-pane p-0 fade" id="trending-elec-tab" role="tabpanel" aria-labelledby="trending-elec-link">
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
                                                    "items":3,
                                                    "nav": true
                                                },
                                                "1600": {
                                                    "items":5,
                                                    "nav": true
                                                }
                                            }
                                        }'>
                                        <?php
                                                        $req8180=$bdd->prepare("Select * from electronique where id_typeeee='electro' LIMIT 27");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>
                            <div class="product product-2" style="background-color: #1d1d1d;">
                            <figure class="product-media">
                                            <span class="product-label" style="color:black;background-color:#fff;"><?php echo $dns8[13];?></span>
                                            <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="Product image" class="product-image-hover">
                                            </a>
                                            <div class="product-action product-action-transparent" style="background-color: #1d1d1d;">
                                            <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jjijdjdjjdjjdjd202io".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[5]; ?>" data-img="<?php echo $dns8[6]; ?>" data-categ="<?php echo "6"; ?>"><span style="color:#fff">Ajouter au panier</span></a>
                                                <script>
$(document).ready(function() {
    $('#<?php echo "jjijdjdjjdjjdjd202io".$dns8[0]; ?>').on('click', function(e) {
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
            
                                <div class="product-body" style="background-color: #1d1d1d;margin-top:10px;margin-left:15px;">
                                            <h3 class="product-title"><a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="color: #fff;font-size: 20px;">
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
                                                <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" style="color: #ddd;font-size: 14px;"><?php echo $dns8[2];?></a>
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
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" class="active">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="product desc">
                                                    </a>
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[8];?>" alt="product desc">
                                                    </a>
                
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="product desc">
                                                    </a>
                                            </div>
                                        </div><!-- End .product-body -->
                            </div><!-- End .product -->

                            <?php }?> 
                                    </div><!-- End .owl-carousel -->
                                </div><!-- .End .tab-pane -->
                                <div class="tab-pane p-0 fade" id="trending-furn-tab" role="tabpanel" aria-labelledby="trending-furn-link">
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
                                                    "items":3,
                                                    "nav": true
                                                },
                                                "1600": {
                                                    "items":5,
                                                    "nav": true
                                                }
                                            }
                                        }'>
                                        <?php
                                                        $req8180=$bdd->prepare("Select * from electronique where id_typeeee='fourniture' LIMIT 27");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>
                            <div class="product product-2" style="background-color: #1d1d1d;">
                            <figure class="product-media">
                                            <span class="product-label" style="color:black;background-color:#fff;"><?php echo $dns8[13];?></span>
                                            <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="Product image" class="product-image-hover">
                                            </a>
                                            <div class="product-action product-action-transparent" style="background-color: #1d1d1d;">
                                            <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jjii54s54eeo".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[5]; ?>" data-img="<?php echo $dns8[6]; ?>" data-categ="<?php echo "6"; ?>"><span style="color:#fff">Ajouter au panier</span></a>
                                                <script>
$(document).ready(function() {
    $('#<?php echo "jjii54s54eeo".$dns8[0]; ?>').on('click', function(e) {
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
            
                                <div class="product-body" style="background-color: #1d1d1d;margin-top:10px;margin-left:15px;">
                                            <h3 class="product-title"><a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="color: #fff;font-size: 20px;">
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
                                                <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" style="color: #ddd;font-size: 14px;"><?php echo $dns8[2];?></a>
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
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" class="active">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="product desc">
                                                    </a>
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[8];?>" alt="product desc">
                                                    </a>
                
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="product desc">
                                                    </a>
                                            </div>
                                        </div><!-- End .product-body -->
                            </div><!-- End .product -->

                            <?php }?> 
                                    </div><!-- End .owl-carousel -->
                                </div><!-- .End .tab-pane -->
                                <div class="tab-pane p-0 fade" id="trending-cloth-tab" role="tabpanel" aria-labelledby="trending-cloth-link">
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
                                                    "items":3,
                                                    "nav": true
                                                },
                                                "1600": {
                                                    "items":5,
                                                    "nav": true
                                                }
                                            }
                                        }'>
                                        <?php
                                                        $req8180=$bdd->prepare("Select * from electronique where id_typeeee='cloth' LIMIT 27");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>
                            <div class="product product-2" style="background-color: #1d1d1d;">
                            <figure class="product-media">
                                            <span class="product-label" style="color:black;background-color:#fff;"><?php echo $dns8[13];?></span>
                                            <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="Product image" class="product-image-hover">
                                            </a>
                                            <div class="product-action product-action-transparent" style="background-color: #1d1d1d;">
                                            <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jjifjiidfdio".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[5]; ?>" data-img="<?php echo $dns8[6]; ?>" data-categ="<?php echo "6"; ?>"><span style="color:#fff">Ajouter au panier</span></a>
                                                <script>
$(document).ready(function() {
    $('#<?php echo "jjifjiidfdio".$dns8[0]; ?>').on('click', function(e) {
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
            
                                <div class="product-body" style="background-color: #1d1d1d;margin-top:10px;margin-left:15px;">
                                            <h3 class="product-title"><a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="color: #fff;font-size: 20px;">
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
                                                <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" style="color: #ddd;font-size: 14px;"><?php echo $dns8[2];?></a>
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
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" class="active">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="product desc">
                                                    </a>
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[8];?>" alt="product desc">
                                                    </a>
                
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="product desc">
                                                    </a>
                                            </div>
                                        </div><!-- End .product-body -->
                            </div><!-- End .product -->

                            <?php }?> 
                                    </div><!-- End .owl-carousel -->
                                </div><!-- .End .tab-pane -->
                                <div class="tab-pane p-0 fade" id="trending-acc-tab" role="tabpanel" aria-labelledby="trending-acc-link">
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
                                                    "items":3,
                                                    "nav": true
                                                },
                                                "1600": {
                                                    "items":5,
                                                    "nav": true
                                                }
                                            }
                                        }'>
                                        <?php
                                                        $req8180=$bdd->prepare("Select * from electronique where id_typeeee='gift' LIMIT 27");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>
                            <div class="product product-2" style="background-color: #1d1d1d;">
                            <figure class="product-media">
                                            <span class="product-label" style="color:black;background-color:#fff;"><?php echo $dns8[13];?></span>
                                            <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="Product image" class="product-image-hover">
                                            </a>
                                            <div class="product-action product-action-transparent" style="background-color: #1d1d1d;">
                                            <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jjiidgzfdo".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[5]; ?>" data-img="<?php echo $dns8[6]; ?>" data-categ="<?php echo "6"; ?>"><span style="color:#fff">Ajouter au panier</span></a>
                                                <script>
$(document).ready(function() {
    $('#<?php echo "jjiidgzfdo".$dns8[0]; ?>').on('click', function(e) {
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
            
                                <div class="product-body" style="background-color: #1d1d1d;margin-top:10px;margin-left:15px;">
                                            <h3 class="product-title"><a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="color: #fff;font-size: 20px;">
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
                                                <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" style="color: #ddd;font-size: 14px;"><?php echo $dns8[2];?></a>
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
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" class="active">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="product desc">
                                                    </a>
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[8];?>" alt="product desc">
                                                    </a>
                
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="product desc">
                                                    </a>
                                            </div>
                                        </div><!-- End .product-body -->
                            </div><!-- End .product -->

                            <?php }?> 
                                    </div><!-- End .owl-carousel -->
                                </div><!-- .End .tab-pane -->
                            </div><!-- End .tab-content -->
                        </div><!-- End .bg-lighter -->

                        <div class="mb-5"></div><!-- End .mb-5 -->

                        <div class="row cat-banner-row electronics">
                            <div class="col-xl-3 col-xxl-4">
                                <div class="cat-banner row no-gutters">
                                    <div class="cat-banner-list col-sm-6 d-xl-none d-xxl-flex" style="background-image: url(assets/images/demos/demo-14/banners/banner-bg-1.jpg);">
                                        <div class="banner-list-content">
                                            <h2><a href="#">Electronics</a></h2>

                                            <ul>
                                                <li><a href="#">Cell Phones</a></li>
                                                <li><a href="#">Computers</a></li>
                                                <li><a href="#">TV & Video</a></li>
                                                <li><a href="#">Smart Home</a></li>
                                                <li><a href="#">Audi</a></li>
                                                <li><a href="#">Home Audio & Theater</a></li>
                                                <li class="list-all-link"><a href="#">See All Departments</a></li>
                                            </ul>
                                        </div><!-- End .banner-list-content -->
                                    </div><!-- End .col-sm-6 -->

                                    <div class="col-sm-6 col-xl-12 col-xxl-6">
                                        <div class="banner banner-overlay">
                                            <a href="electro.php">
                                                <img src="assets/images/demos/demo-14/banners/banner-5.jpg" alt="Banner img desc">
                                            </a>

                                            <div class="banner-content">
                                                <h4 class="banner-subtitle text-white"><a href="electro.php">Best Deals</a></h4><!-- End .banner-subtitle -->
                                                <h3 class="banner-title text-white"><a href="electro.php">Canon EOS <br>Mega Sale <br><span>Up To 20% Off</span></a></h3><!-- End .banner-title -->
                                                <a href="electro.php" class="banner-link">Shop Now <i class="icon-long-arrow-right"></i></a>
                                            </div><!-- End .banner-content -->
                                        </div><!-- End .banner -->
                                    </div><!-- End .col-sm-6 -->
                                </div><!-- End .cat-banner -->
                            </div><!-- End .col-xl-3 -->

                            <div class="col-xl-9 col-xxl-8">
                                <div class="owl-carousel owl-full carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                                    data-owl-options='{
                                        "nav": true, 
                                        "dots": false,
                                        "margin": 20,
                                        "loop": false,
                                        "responsive": {
                                            "0": {
                                                "items":2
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
                                                "items":3
                                            },
                                            "1600": {
                                                "items":4
                                            }
                                        }
                                    }'>
                                    <?php
                                                        $req8180=$bdd->prepare("Select * from electronique where id_typeeee='electro' LIMIT 27");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>
                            <div class="product product-2" style="background-color: #1d1d1d;">
                            <figure class="product-media">
                                            <span class="product-label" style="color:black;background-color:#fff;"><?php echo $dns8[13];?></span>
                                            <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="Product image" class="product-image-hover">
                                            </a>
                                            <div class="product-action product-action-transparent" style="background-color: #1d1d1d;">
                                            <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jjiio545".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[5]; ?>" data-img="<?php echo $dns8[6]; ?>" data-categ="<?php echo "6"; ?>"><span style="color:#fff">Ajouter au panier</span></a>
                                                <script>
$(document).ready(function() {
    $('#<?php echo "jjiio545".$dns8[0]; ?>').on('click', function(e) {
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
            
                                <div class="product-body" style="background-color: #1d1d1d;margin-top:10px;margin-left:15px;">
                                            <h3 class="product-title"><a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="color: #fff;font-size: 20px;">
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
                                                <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" style="color: #ddd;font-size: 14px;"><?php echo $dns8[2];?></a>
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
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" class="active">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="product desc">
                                                    </a>
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[8];?>" alt="product desc">
                                                    </a>
                
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="product desc">
                                                    </a>
                                            </div>
                                        </div><!-- End .product-body -->
                            </div><!-- End .product -->

                            <?php }?> 
                                </div><!-- End .owl-carousel -->
                            </div><!-- End .col-xl-9 -->
                        </div><!-- End .row cat-banner-row -->

                        <div class="mb-3"></div><!-- End .mb-3 -->

                        <div class="row cat-banner-row furniture">
                            <div class="col-xl-3 col-xxl-4">
                                <div class="cat-banner row no-gutters">
                                    <div class="cat-banner-list col-sm-6 d-xl-none d-xxl-flex" style="background-image: url(assets/images/demos/demo-14/banners/banner-bg-2.jpg);">
                                        <div class="banner-list-content">
                                            <h2><a href="#">Furniture </a></h2>

                                            <ul>
                                                <li><a href="#">Bedroom </a></li>
                                                <li><a href="#">Office</a></li>
                                                <li><a href="#">Living Room</a></li>
                                                <li><a href="#">Kitchen & Dining</a></li>
                                                <li><a href="#">Decoration</a></li>
                                                <li><a href="#">Outdoor</a></li>
                                                <li class="list-all-link"><a href="#">See All Departments</a></li>
                                            </ul>
                                        </div><!-- End .banner-list-content -->
                                    </div><!-- End .col-sm-6 -->

                                    <div class="col-sm-6 col-xl-12 col-xxl-6">
                                        <div class="banner banner-overlay">
                                            <a href="fourniture.php">
                                                <img src="assets/images/demos/demo-14/banners/banner-6.jpg" alt="Banner img desc">
                                            </a>

                                            <div class="banner-content">
                                                <h4 class="banner-subtitle text-white"><a href="fourniture.php">Best Deals</a></h4><!-- End .banner-subtitle -->
                                                <h3 class="banner-title text-white"><a href="fourniture.php">Furniture Sets <br><span>Up To 30% Off</span></a></h3><!-- End .banner-title -->
                                                <a href="fourniture.php" class="banner-link">Shop Now <i class="icon-long-arrow-right"></i></a>
                                            </div><!-- End .banner-content -->
                                        </div><!-- End .banner -->
                                    </div><!-- End .col-sm-6 -->
                                </div><!-- End .cat-banner -->
                            </div><!-- End .col-xl-3 -->

                            <div class="col-xl-9 col-xxl-8">
                                <div class="owl-carousel owl-full carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                                    data-owl-options='{
                                        "nav": true, 
                                        "dots": false,
                                        "margin": 20,
                                        "loop": false,
                                        "responsive": {
                                            "0": {
                                                "items":2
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
                                                "items":3
                                            },
                                            "1600": {
                                                "items":4
                                            }
                                        }
                                    }'>
                                    <?php
                                                        $req8180=$bdd->prepare("Select * from electronique where id_typeeee='fourniture' LIMIT 27");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>
                            <div class="product product-2" style="background-color: #1d1d1d;">
                            <figure class="product-media">
                                            <span class="product-label" style="color:black;background-color:#fff;"><?php echo $dns8[13];?></span>
                                            <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="Product image" class="product-image-hover">
                                            </a>
                                            <div class="product-action product-action-transparent" style="background-color: #1d1d1d;">
                                            <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jjii545o".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[5]; ?>" data-img="<?php echo $dns8[6]; ?>" data-categ="<?php echo "6"; ?>"><span style="color:#fff">Ajouter au panier</span></a>
                                                <script>
$(document).ready(function() {
    $('#<?php echo "jjii545o".$dns8[0]; ?>').on('click', function(e) {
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
            
                                <div class="product-body" style="background-color: #1d1d1d;margin-top:10px;margin-left:15px;">
                                            <h3 class="product-title"><a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="color: #fff;font-size: 20px;">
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
                                                <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" style="color: #ddd;font-size: 14px;"><?php echo $dns8[2];?></a>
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
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" class="active">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="product desc">
                                                    </a>
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[8];?>" alt="product desc">
                                                    </a>
                
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="product desc">
                                                    </a>
                                            </div>
                                        </div><!-- End .product-body -->
                            </div><!-- End .product -->

                            <?php }?> 
                                </div><!-- End .owl-carousel -->
                            </div><!-- End .col-xl-9 -->
                        </div><!-- End .row cat-banner-row -->

                        <div class="mb-3"></div><!-- End .mb-3 -->

                        <div class="row">
                            <div class="col-md-6">
                                <div class="banner banner-overlay">
                                    <a href="cloth.php">
                                        <img src="assets/images/demos/demo-14/banners/banner-7.jpg" alt="Banner img desc">
                                    </a>

                                    <div class="banner-content">
                                        <h4 class="banner-subtitle text-white d-none d-sm-block"><a href="cloth.php">Spring Sale is Coming</a></h4><!-- End .banner-subtitle -->
                                        <h3 class="banner-title text-white"><a href="cloth.php">Floral T-shirts and Vests  <br><span>Spring Sale</span></a></h3><!-- End .banner-title -->
                                        <a href="cloth.php" class="banner-link">Shop Now <i class="icon-long-arrow-right"></i></a>
                                    </div><!-- End .banner-content -->
                                </div><!-- End .banner -->
                            </div><!-- End .col-md-6 -->

                            <div class="col-md-6">
                                <div class="banner banner-overlay">
                                    <a href="electro.php">
                                        <img src="assets/images/demos/demo-14/banners/banner-8.jpg" alt="Banner img desc">
                                    </a>

                                    <div class="banner-content">
                                        <h4 class="banner-subtitle text-white d-none d-sm-block"><a href="electro.php">Amazing Value</a></h4><!-- End .banner-subtitle -->
                                        <h3 class="banner-title text-white"><a href="electro.php">Upgrade and Save <br><span>On The Latest Apple Devices</span></a></h3><!-- End .banner-title -->
                                        <a href="electro.php" class="banner-link">Shop Now <i class="icon-long-arrow-right"></i></a>
                                    </div><!-- End .banner-content -->
                                </div><!-- End .banner banner-overlay -->
                            </div><!-- End .col-md-6 -->
                        </div><!-- End .row -->

                        <div class="mb-3"></div><!-- End .mb-3 -->

                        <div class="row cat-banner-row clothing">
                            <div class="col-xl-3 col-xxl-4">
                                <div class="cat-banner row no-gutters">
                                    <div class="cat-banner-list col-sm-6 d-xl-none d-xxl-flex" style="background-image: url(assets/images/demos/demo-14/banners/banner-bg-3.jpg);">
                                        <div class="banner-list-content">
                                            <h2><a href="#">Clothing  </a></h2>

                                            <ul>
                                                <li><a href="#">Best Sellers</a></li>
                                                <li><a href="#">Trending</a></li>
                                                <li><a href="#">Women</a></li>
                                                <li><a href="#">Man</a></li>
                                                <li><a href="#">Shoes</a></li>
                                                <li><a href="#">Accessories</a></li>
                                                <li class="list-all-link"><a href="#">See All Departments</a></li>
                                            </ul>
                                        </div><!-- End .banner-list-content -->
                                    </div><!-- End .col-sm-6 -->

                                    <div class="col-sm-6 col-xl-12 col-xxl-6">
                                        <div class="banner banner-overlay">
                                            <a href="cloth.php">
                                                <img src="assets/images/demos/demo-14/banners/banner-9.jpg" alt="Banner img desc">
                                            </a>

                                            <div class="banner-content">
                                                <h4 class="banner-subtitle text-white"><a href="cloth.php">Best Deals</a></h4><!-- End .banner-subtitle -->
                                                <h3 class="banner-title text-white"><a href="cloth.php">Clearance <br>Outerwear<br><span>Up To 70% Off</span></a></h3><!-- End .banner-title -->
                                                <a href="cloth.php" class="banner-link">Shop Now <i class="icon-long-arrow-right"></i></a>
                                            </div><!-- End .banner-content -->
                                        </div><!-- End .banner -->
                                    </div><!-- End .col-sm-6 -->
                                </div><!-- End .cat-banner -->
                            </div><!-- End .col-xl-3 -->

                            <div class="col-xl-9 col-xxl-8">
                                <div class="owl-carousel owl-full carousel-equal-height carousel-with-shadow" data-toggle="owl" 
                                    data-owl-options='{
                                        "nav": true, 
                                        "dots": false,
                                        "margin": 20,
                                        "loop": false,
                                        "responsive": {
                                            "0": {
                                                "items":2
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
                                                "items":3
                                            },
                                            "1600": {
                                                "items":4
                                            }
                                        }
                                    }'>
                                    <?php
                                                        $req8180=$bdd->prepare("Select * from electronique where id_typeeee='shoes' LIMIT 27");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>
                            <div class="product product-2" style="background-color: #1d1d1d;">
                            <figure class="product-media">
                                            <span class="product-label" style="color:black;background-color:#fff;"><?php echo $dns8[13];?></span>
                                            <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                                <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="Product image" class="product-image-hover">
                                            </a>
                                            <div class="product-action product-action-transparent" style="background-color: #1d1d1d;">
                                            <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jjiio".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[5]; ?>" data-img="<?php echo $dns8[6]; ?>" data-categ="<?php echo "6"; ?>"><span style="color:#fff">Ajouter au panier</span></a>
                                                <script>
$(document).ready(function() {
    $('#<?php echo "jjiio".$dns8[0]; ?>').on('click', function(e) {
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
            
                                <div class="product-body" style="background-color: #1d1d1d;margin-top:10px;margin-left:15px;">
                                            <h3 class="product-title"><a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[13];?>" style="color: #fff;font-size: 20px;">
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
                                                <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" style="color: #ddd;font-size: 14px;"><?php echo $dns8[2];?></a>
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
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>" class="active">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[7];?>" alt="product desc">
                                                    </a>
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[8];?>" alt="product desc">
                                                    </a>
                
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[9];?>" alt="product desc">
                                                    </a>
                                            </div>
                                        </div><!-- End .product-body -->
                            </div><!-- End .product -->

                            <?php }?> 
                                </div><!-- End .owl-carousel -->
                            </div><!-- End .col-xl-9 -->
                        </div><!-- End .row cat-banner-row -->

                        <div class="mb-3"></div><!-- End .mb-3 -->

                         

                       

                        

                        
                    </div><!-- End .col-lg-9 col-xxl-10 -->

                    <aside class="col-xl-3 col-xxl-2 order-xl-first">
                        <div class="sidebar sidebar-home">
                            <div class="row">
                                <div class="col-sm-6 col-xl-12">
                                    <div class="widget widget-banner">
                                        <div class="banner banner-overlay">
                                            <a href="#">
                                                <img src="assets/images/demos/demo-14/banners/banner-11.jpg" alt="Banner img desc">
                                            </a>

                                            <div class="banner-content banner-content-top banner-content-right text-right">
                                                <h3 class="banner-title text-white"><a href="fourniture.php">Maximum Comfort <span>Sofas -20% Off</span></a></h3><!-- End .banner-title -->
                                                <a href="fourniture.php" class="banner-link">Shop Now <i class="icon-long-arrow-right"></i></a>
                                            </div><!-- End .banner-content -->
                                        </div><!-- End .banner banner-overlay -->
                                    </div><!-- End .widget widget-banner -->
                                </div><!-- End .col-sm-6 col-xl-12 -->

                                <div class="col-sm-6 col-xl-12 mb-2">
                                    <div class="widget widget-products">
                                        <h4 class="widget-title"><span>Bestsellers</span></h4><!-- End .widget-title -->

                                        <div class="products">

                                        <?php
                                                        $req8180=$bdd->prepare("Select * from electronique  LIMIT 6");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>

                                            <div class="product product-sm">
                                                <figure class="product-media">
                                                    <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                        <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                                    </a>
                                                </figure>

                                                <div class="product-body">
                                                    <h5 class="product-title"><a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>"><?php echo $dns8[2];?></a></h5><!-- End .product-title -->
                                                    <div class="product-price">
                                                         <?php echo $dns8[5]; ?> DA
                                                    </div><!-- End .product-price -->
                                                </div><!-- End .product-body -->
                                            </div><!-- End .product product-sm -->

                                            <?php }?> 
                                        </div><!-- End .products -->
                                    </div><!-- End .widget widget-products -->
                                </div><!-- End .col-sm-6 col-xl-12 -->
                                
                                <div class="col-12">
                                    <div class="widget widget-deals">
                                        <h4 class="widget-title"><span>Special Offer</span></h4><!-- End .widget-title -->

                                        <div class="row">
                                            <div class="col-sm-6 col-xl-12">
                                            <?php
                                                        $req8180=$bdd->prepare("Select * from electronique where id=3 ");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>
                                                <div class="product text-center">
                                                    <figure class="product-media">
                                                        <span class="product-label label-sale">Deal of the week</span>
                                                        <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                            <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                                        </a>

                                                       

                                                        <div class="product-action">
                                                        <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "jjiizrze4o".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[5]; ?>" data-img="<?php echo $dns8[6]; ?>" data-categ="<?php echo "6"; ?>"><span style="color:#fff">Ajouter au panier</span></a>
                                                <script>
$(document).ready(function() {
    $('#<?php echo "jjiizrze4o".$dns8[0]; ?>').on('click', function(e) {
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
                                                        <div class="product-cat">
                                                            <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">Bershka</a>
                                                        </div><!-- End .product-cat -->
                                                        <h3 class="product-title"><a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>"><?php echo $dns8[2];?></a></h3><!-- End .product-title -->
                                                        <div class="product-price">
                                                            <span class="new-price"><?php echo $dns8[5];?> DA</span>
                                                            <span class="old-price">Was 6200 DA</span>
                                                        </div><!-- End .product-price -->
                                                        <div class="ratings-container">
                                                            <div class="ratings">
                                                                <div class="ratings-val" style="width: 100%;"></div><!-- End .ratings-val -->
                                                            </div><!-- End .ratings -->
                                                            <span class="ratings-text">( 4 Reviews )</span>
                                                        </div><!-- End .rating-container -->

                                                        
                                                    </div><!-- End .product-body -->

                                                    <div class="product-countdown" data-until="+44h" data-relative="true" data-labels-short="true"></div><!-- End .product-countdown -->
                                                </div><!-- End .product -->
                                                <?php }?> 
                                            </div><!-- End .col-sm-6 col-xl-12 -->

                                            <div class="col-sm-6 col-xl-12">
                                                <?php
                                                        $req8180=$bdd->prepare("Select * from electronique where id=4 ");
                                                        $req8180->execute();
                                                        
                                                        while(($dns8= $req8180->fetch()) )
                                                        {                                                     
                                                ?>
                                                <div class="product text-center">
                                                    <figure class="product-media">
                                                        <span class="product-label label-sale">Deal of the week</span>
                                                        <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">
                                                            <img src="assets/images/ecomproject/<?php echo $dns8[6];?>" alt="Product image" class="product-image">
                                                        </a>

                                                       

                                                        <div class="product-action">
                                                        <a href="#" class="btn-product btn-cart add-to-cart" id="<?php echo "siojfiosd21212".$dns8[0]; ?>" data-id="<?php echo $dns8[0]; ?>" data-libelle="<?php echo $dns8[1]; ?>" data-prix="<?php echo $dns8[5]; ?>" data-img="<?php echo $dns8[6]; ?>" data-categ="<?php echo "6"; ?>"><span style="color:#fff">Ajouter au panier</span></a>
                                                <script>
$(document).ready(function() {
    $('#<?php echo "siojfiosd21212".$dns8[0]; ?>').on('click', function(e) {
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
                                                        <div class="product-cat">
                                                            <a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>">Nike</a>
                                                        </div><!-- End .product-cat -->
                                                        <h3 class="product-title"><a href="product2.php?dns=<?php echo $dns8[0];?>&cat=<?php echo $dns8[14];?>"><?php echo $dns8[2];?></a></h3><!-- End .product-title -->
                                                        <div class="product-price">
                                                            <span class="new-price"><?php echo $dns8[5];?> DA</span>
                                                            <span class="old-price">Was 6200 DA</span>
                                                        </div><!-- End .product-price -->
                                                        <div class="ratings-container">
                                                            <div class="ratings">
                                                                <div class="ratings-val" style="width: 100%;"></div><!-- End .ratings-val -->
                                                            </div><!-- End .ratings -->
                                                            <span class="ratings-text">( 4 Reviews )</span>
                                                        </div><!-- End .rating-container -->

                                                        
                                                    </div><!-- End .product-body -->

                                                    <div class="product-countdown" data-until="+52h" data-relative="true" data-labels-short="true"></div><!-- End .product-countdown -->
                                                </div><!-- End .product -->
                                                <?php }?> 
                                            </div><!-- End .col-sm-6 col-xl-12 -->
                                        </div><!-- End .row -->
                                    </div><!-- End .widget widget-deals -->
                                </div><!-- End .col-sm-6 col-lg-xl -->
                                
                                <div class="col-sm-6 col-xl-12">
                                    <div class="widget widget-banner">
                                        <div class="banner banner-overlay">
                                            <a href="electro.php">
                                                <img src="assets/images/demos/demo-14/banners/banner-12.jpg" alt="Banner img desc">
                                            </a>

                                            <div class="banner-content banner-content-top">
                                                <h3 class="banner-title text-white"><a href="electro.php">Take Better Photos <br><span>With</span> Canon EOS <br><span>Up To 20% Off</span></a></h3><!-- End .banner-title -->
                                                <a href="electro.php" class="banner-link">Shop Now <i class="icon-long-arrow-right"></i></a>
                                            </div><!-- End .banner-content -->
                                        </div><!-- End .banner banner-overlay -->
                                    </div><!-- End .widget widget-banner -->
                                </div><!-- End .col-sm-6 col-lg-12 -->
                            </div><!-- End .row -->
                        </div><!-- End .sidebar sidebar-home -->
                    </aside><!-- End .col-lg-3 col-xxl-2 -->
                </div><!-- End .row -->
            </div><!-- End .container-fluid -->
        </main><!-- End .main -->

        <?php include_once 'footer.php'; ?>
    </div><!-- End .page-wrapper -->
    <button id="scroll-top" title="Back to Top"><i class="icon-arrow-up"></i></button>

    <!-- Mobile Menu -->
    <div class="mobile-menu-overlay"></div><!-- End .mobil-menu-overlay -->

    <div class="mobile-menu-container">
        <div class="mobile-menu-wrapper">
            <span class="mobile-menu-close"><i class="icon-close"></i></span>
            
            <form action="#" method="get" class="mobile-search">
                <label for="mobile-search" class="sr-only">Search</label>
                <input type="search" class="form-control" name="mobile-search" id="mobile-search" placeholder="Search in..." required>
                <button class="btn btn-primary" type="submit"><i class="icon-search"></i></button>
            </form>

            <ul class="nav nav-pills-mobile" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="mobile-menu-link" data-toggle="tab" href="#mobile-menu-tab" role="tab" aria-controls="mobile-menu-tab" aria-selected="true">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="mobile-cats-link" data-toggle="tab" href="#mobile-cats-tab" role="tab" aria-controls="mobile-cats-tab" aria-selected="false">Categories</a>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="mobile-menu-tab" role="tabpanel" aria-labelledby="mobile-menu-link">
                    <nav class="mobile-nav">
                        <ul class="mobile-menu">
                            <li class="active">
                                <a href="index.php">Home</a>
                            </li>
                            <li>
                                <a href="category.html">Shop</a>
                                <ul>
                                    <li><a href="category-list.html">Shop List</a></li>
                                    <li><a href="category-2cols.html">Shop Grid 2 Columns</a></li>
                                    <li><a href="category.html">Shop Grid 3 Columns</a></li>
                                    <li><a href="category-4cols.html">Shop Grid 4 Columns</a></li>
                                    <li><a href="category-boxed.html"><span>Shop Boxed No Sidebar<span class="tip tip-hot">Hot</span></span></a></li>
                                    <li><a href="category-fullwidth.html">Shop Fullwidth No Sidebar</a></li>
                                    <li><a href="product-category-boxed.html">Product Category Boxed</a></li>
                                    <li><a href="product-category-fullwidth.html"><span>Product Category Fullwidth<span class="tip tip-new">New</span></span></a></li>
                                    <li><a href="cart.html">Cart</a></li>
                                    <li><a href="checkout.html">Checkout</a></li>
                                    <li><a href="wishlist.html">Wishlist</a></li>
                                    <li><a href="#">Lookbook</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="product.html" class="sf-with-ul">Product</a>
                                <ul>
                                    <li><a href="product.html">Default</a></li>
                                    <li><a href="product-centered.html">Centered</a></li>
                                    <li><a href="product-extended.html"><span>Extended Info<span class="tip tip-new">New</span></span></a></li>
                                    <li><a href="product-gallery.html">Gallery</a></li>
                                    <li><a href="product-sticky.html">Sticky Info</a></li>
                                    <li><a href="product-sidebar.html">Boxed With Sidebar</a></li>
                                    <li><a href="product-fullwidth.html">Full Width</a></li>
                                    <li><a href="product-masonry.html">Masonry Sticky Info</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#">Pages</a>
                                <ul>
                                    <li>
                                        <a href="about.html">About</a>

                                        <ul>
                                            <li><a href="about.html">About 01</a></li>
                                            <li><a href="about-2.html">About 02</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="contact.html">Contact</a>

                                        <ul>
                                            <li><a href="contact.html">Contact 01</a></li>
                                            <li><a href="contact-2.html">Contact 02</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="login.html">Login</a></li>
                                    <li><a href="faq.html">FAQs</a></li>
                                    <li><a href="404.html">Error 404</a></li>
                                    <li><a href="coming-soon.html">Coming Soon</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="blog.html">Blog</a>

                                <ul>
                                    <li><a href="blog.html">Classic</a></li>
                                    <li><a href="blog-listing.html">Listing</a></li>
                                    <li>
                                        <a href="#">Grid</a>
                                        <ul>
                                            <li><a href="blog-grid-2cols.html">Grid 2 columns</a></li>
                                            <li><a href="blog-grid-3cols.html">Grid 3 columns</a></li>
                                            <li><a href="blog-grid-4cols.html">Grid 4 columns</a></li>
                                            <li><a href="blog-grid-sidebar.html">Grid sidebar</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="#">Masonry</a>
                                        <ul>
                                            <li><a href="blog-masonry-2cols.html">Masonry 2 columns</a></li>
                                            <li><a href="blog-masonry-3cols.html">Masonry 3 columns</a></li>
                                            <li><a href="blog-masonry-4cols.html">Masonry 4 columns</a></li>
                                            <li><a href="blog-masonry-sidebar.html">Masonry sidebar</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="#">Mask</a>
                                        <ul>
                                            <li><a href="blog-mask-grid.html">Blog mask grid</a></li>
                                            <li><a href="blog-mask-masonry.html">Blog mask masonry</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="#">Single Post</a>
                                        <ul>
                                            <li><a href="single.html">Default with sidebar</a></li>
                                            <li><a href="single-fullwidth.html">Fullwidth no sidebar</a></li>
                                            <li><a href="single-fullwidth-sidebar.html">Fullwidth with sidebar</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="elements-list.html">Elements</a>
                                <ul>
                                    <li><a href="elements-products.html">Products</a></li>
                                    <li><a href="elements-typography.html">Typography</a></li>
                                    <li><a href="elements-titles.html">Titles</a></li>
                                    <li><a href="elements-banners.html">Banners</a></li>
                                    <li><a href="elements-product-category.html">Product Category</a></li>
                                    <li><a href="elements-video-banners.html">Video Banners</a></li>
                                    <li><a href="elements-buttons.html">Buttons</a></li>
                                    <li><a href="elements-accordions.html">Accordions</a></li>
                                    <li><a href="elements-tabs.html">Tabs</a></li>
                                    <li><a href="elements-testimonials.html">Testimonials</a></li>
                                    <li><a href="elements-blog-posts.html">Blog Posts</a></li>
                                    <li><a href="elements-portfolio.html">Portfolio</a></li>
                                    <li><a href="elements-cta.html">Call to Action</a></li>
                                    <li><a href="elements-icon-boxes.html">Icon Boxes</a></li>
                                </ul>
                            </li>
                        </ul>
                    </nav><!-- End .mobile-nav -->
                </div><!-- .End .tab-pane -->
                <div class="tab-pane fade" id="mobile-cats-tab" role="tabpanel" aria-labelledby="mobile-cats-link">
                    <nav class="mobile-cats-nav">
                        <ul class="mobile-cats-menu">
                            <li><a class="mobile-cats-lead" href="#">Daily offers</a></li>
                            <li><a class="mobile-cats-lead" href="#">Gift Ideas</a></li>
                            <li><a href="#">Beds</a></li>
                            <li><a href="#">Lighting</a></li>
                            <li><a href="#">Sofas & Sleeper sofas</a></li>
                            <li><a href="#">Storage</a></li>
                            <li><a href="#">Armchairs & Chaises</a></li>
                            <li><a href="#">Decoration </a></li>
                            <li><a href="#">Kitchen Cabinets</a></li>
                            <li><a href="#">Coffee & Tables</a></li>
                            <li><a href="#">Outdoor Furniture </a></li>
                        </ul><!-- End .mobile-cats-menu -->
                    </nav><!-- End .mobile-cats-nav -->
                </div><!-- .End .tab-pane -->
            </div><!-- End .tab-content -->

            <div class="social-icons">
                <a href="#" class="social-icon" target="_blank" title="Facebook"><i class="icon-facebook-f"></i></a>
                <a href="#" class="social-icon" target="_blank" title="Twitter"><i class="icon-twitter"></i></a>
                <a href="#" class="social-icon" target="_blank" title="Instagram"><i class="icon-instagram"></i></a>
                <a href="#" class="social-icon" target="_blank" title="Youtube"><i class="icon-youtube"></i></a>
            </div><!-- End .social-icons -->
        </div><!-- End .mobile-menu-wrapper -->
    </div><!-- End .mobile-menu-container -->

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
    <script src="assets/js/bootstrap-input-spinner.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/jquery.plugin.min.js"></script>
    <script src="assets/js/jquery.countdown.min.js"></script>
    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/demos/demo-14.js"></script>
</body>



</html>