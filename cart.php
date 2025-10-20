<?php

session_start();
include_once 'fonction.php';
$bdd=bdd();

?>
<!DOCTYPE html>
<html lang="en">


<!-- EcomProject/cart.html  22 Nov 2019 09:55:06 GMT -->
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

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/plugins/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="assets/css/plugins/magnific-popup/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/plugins/nouislider/nouislider.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/skins/skin-demo-5.css">
    <link rel="stylesheet" href="assets/css/demos/demo-5.css">
    <link rel="stylesheet" href="assets/css/demos/demo-155.css">
    <!-- Main CSS File -->
    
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
                 
            }
            #preloader {
  background-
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

<body>

    <div class="page-wrapper">
    <?php include_once 'header.php';  ?> 

        <main class="main" >
            <div class="intro-slider-container mb-0">
                <div class="intro-slider owl-carousel owl-theme owl-nav-inside owl-light" data-toggle="owl" data-owl-options='{"nav": false, "dots": false}'>
                    <div class="intro-slide" style="background-image: url(assets/ygcuzdj.png);">
                        <div class="container intro-content text-center" style="margin-top: 200px;">
                            <h1 class="intro-title text-white" ><span style="letter-spacing: 0.08em!important;">View</span> Cart </h1><!-- End .intro-title -->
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

                    <div class="intro-slide" style="background-image: url(assets/ygcuzdj.png);">
                        <div class="container intro-content text-center" style="margin-top: 200px;">
                            <h1 class="intro-title text-white">Votre avenir est en vue</h1><!-- End .intro-title -->
                        </div><!-- End .intro-content -->
                    </div><!-- End .intro-slide -->

                    <div class="intro-slide" style="background-image: url(assets/ygcuzdj.png);">
                        <div class="container intro-content text-center" style="margin-top: 200px;">
                            <h1 class="intro-title text-white">L'art de mieux voir</h1><!-- End .intro-title -->
                        </div><!-- End .intro-content -->
                    </div><!-- End .intro-slide -->
                </div><!-- End .intro-slider owl-carousel owl-theme -->
            </div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" style="font-size: 18px;">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #c96;font-size: 18px;">My Cart</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
            	<div class="cart">
	                <div class="container">
	                	<div class="row">
	                		<div class="col-lg-9">
	                			<table class="table table-cart table-mobile">
									<thead>
										<tr style="font-weight: 500;letter-spacing: 1px;text-transform: uppercase;">
											<th style="font-size: 16px;color: #000;">Products</th>
											<th style="font-size: 16px;color: #000;">Price</th>
											<th style="font-size: 16px;color: #000;">Quantity</th>
											<th style="font-size: 16px;color: #000;">Total</th>
											<th></th>
										</tr>
									</thead>
                                    <?php
if (isset($_SESSION['panier']) && isset($_SESSION['panier']['libelleProduit'])) {
    $nbArticles = count($_SESSION['panier']['libelleProduit']);
    
} else {
    $nbArticles = 0; // Valeur par défaut si le panier ou l'indice 'libelleProduit' n'est pas défini
    
}
?>
									<tbody>
                                    <?php
if($nbArticles!=0) 
                    {
                        ?>
                                    <?php

for ($i=0 ;$i < $nbArticles ; $i++)
{
    ?>
										<tr>
											<td class="product-col" >
												<div class="product">
													<figure class="product-media">
														<a href="#">
															<img src="assets/images/ecomproject/<?php echo strval($_SESSION['panier']['imgProduit'][$i]);?>" alt="Product image">
														</a>
													</figure>

													<h3 class="product-title">
														<a href="#" ><?php echo  $_SESSION['panier']['libelleProduit'][$i];  ?></a>
													</h3><!-- End .product-title -->
												</div><!-- End .product -->
											</td>
											<td class="price-col" ><?php echo  $_SESSION['panier']['prixProduit'][$i]." DA";  ?></td>
											<td class="quantity-col">
                                                <div class="cart-product-quantity">
                                                    <input type="number" id="buttonadddd-<?php echo $i;  ?>" class="form-control" value="<?php echo  $_SESSION['panier']['qteProduit'][$i];  ?>" min="1" max="30" step="1" data-decimals="0" data-idprod="<?php echo  $_SESSION['panier']['idGlobalProduit'][$i];  ?>" data-libelle="<?php echo  $_SESSION['panier']['libelleProduit'][$i];  ?>" data-prix="<?php echo  $_SESSION['panier']['prixProduit'][$i]." DA";  ?>" data-img="<?php echo strval($_SESSION['panier']['imgProduit'][$i]);?>" required>
                                                </div><!-- End .cart-product-quantity -->
                                            </td>
                                       <script>
$(document).ready(function() {
    $('.icon-plus').on('click', function(e) {
        e.preventDefault();
        var idProduit = $(this).data('idprod');
        var libelleProduit = $(this).data('libelle');
        var prixProduit = $(this).data('prix');
        var imgProduit = $(this).data('img');
        var qntit = $(this).val();
        alert("hello");

        $.ajax({
            type: 'POST',
            url: 'ajouter_au_pannier2.php', 
            data: {
                idProduit: idProduit,
                libelleProduit: libelleProduit,
                prixProduit: prixProduit,
                imgProduit: imgProduit,
                quantite:qntit
            },
            success: function(response) {
                location.reload();
            },

        });
    });
});
</script>
											<td class="total-col" style="color: #c96;"><?php echo  $_SESSION['panier']['prixProduit'][$i]." DA";  ?></td>
											<td class="remove-col"><button class="btn-remove" id="button_<?php echo $i; ?>" title="Supprimer Produit" data-product-index="<?php echo $_SESSION['panier']['idGlobalProduit'][$i]; ?>"><i class="icon-close" ></i></button></td>
                                            
                                        <script>
    $(document).ready(function () {
        
        $('#button_<?php echo $i; ?>').on('click', function (e) {
            e.preventDefault();
            var productIndex = $(this).data('product-index');

            $.ajax({
                type: 'POST',
                url: 'supprimer_produit.php',
                data: {
                    productIndex: productIndex
                },
                success: function (response) {
                    
                    location.reload();
                }
            });
        });
    });
</script>
										</tr>

                                        
                                    <?php
                                    }
                                    ?>
                                                                    <?php
                                    } else {
                                    ?> 
											<td class="product-col" >
												<div class="product">
													<figure class="product-media" style="background-color: transparent;">
														<a href="#">
															<img src="assets/images/logo.png" width="190" alt="EcomProject">
														</a>
													</figure>

													<h3 class="product-title">
														<a href="#" style="color: #000;">Your cart is empty</a>
													</h3><!-- End .product-title -->
												</div><!-- End .product -->
											</td>
                                    <?php
                                    } 
                                    ?>
									</tbody>
								</table><!-- End .table table-wishlist -->

	                			<div class="cart-bottom">
			            			<div class="cart-discount">
                                        <a href="lunette-de-vue.php" class="btn btn-outline-dark-2 btn-block mb-3"><span>POURSUIVRE LES ACHATS</span><i class="icon-refresh"></i></a>
			            			</div><!-- End .cart-discount -->
<style>
.btn.btn-outline-dark-2:hover span {
    color: #000!important; 
    font-weight: 500;
}
.btn.btn-outline-dark-2:hover i{
    color: #000!important; 
}
</style>
			            			<a href="#" class="btn btn-outline-dark-2" id="button_kekek"><span >Supprimer tout</span><i class="icon-refresh"></i></a>
                                    <script>
    $(document).ready(function () {
        
        $('#button_kekek').on('click', function (e) {
            e.preventDefault();
           

            $.ajax({
                type: 'POST',
                url: 'supprimer_tout.php',
                data: {
                   
                },
                success: function (response) {
                    
                    location.reload();
                }
            });
        });
    });
</script>
		            			</div><!-- End .cart-bottom -->
	                		</div><!-- End .col-lg-9 -->
	                		<aside class="col-lg-3">
	                			<div class="summary summary-cart" >
	                				<h3 class="summary-title" >Resume</h3><!-- End .summary-title -->

	                				<table class="table table-summary" >
	                					<tbody>
	                						<tr class="summary-subtotal">
	                							<td style="">Subtotal :</td>
	                							<td style="color: #c96;">
                                                <?php
                            $total=0;
                                  for ($i=0 ;$i < $nbArticles ; $i++)

                                  {
                                  $total+=  $_SESSION['panier']['prixProduit'][$i]*$_SESSION['panier']['qteProduit'][$i];
                                }
                                echo $total."  DA";



                                    ?>
                                                </td>
	                						</tr><!-- End .summary-subtotal -->
	                						<tr class="summary-shipping">
	                							<td >Paiement :</td>
	                							<td >&nbsp;</td>
	                						</tr>

	                						<tr class="summary-shipping-row">
	                							<td>
													<div class="custom-control custom-radio">
														<input type="radio" id="free-shipping" name="shipping" class="custom-control-input">
														<label class="custom-control-label" for="free-shipping" style="color:#000;">By Delivery</label>
													</div><!-- End .custom-control -->
	                							</td>
	                							<td style="color:#ddd;"></td>
	                						</tr><!-- End .summary-shipping-row -->

	                						<tr class="summary-shipping-row">
	                							<td>
	                								<div class="custom-control custom-radio">
														<input type="radio" id="standart-shipping" name="shipping" class="custom-control-input">
														<label class="custom-control-label" for="standart-shipping"  style="color:#000;">In Store</label>
													</div><!-- End .custom-control -->
	                							</td>
	                							<td style="color:#ddd;"></td>
	                						</tr><!-- End .summary-shipping-row -->


	                						<tr class="summary-total">
	                							<td>Total :</td>
	                							<td><?php  echo $total."  DA"; ?></td>
	                						</tr><!-- End .summary-total -->
	                					</tbody>
	                				</table><!-- End .table table-summary -->

	                				<a href="checkout.php" class="btn btn-outline-primary-2 btn-order btn-block">Go to the checkout</a>
	                			</div><!-- End .summary -->

		            			
	                		</aside><!-- End .col-lg-3 -->
	                	</div><!-- End .row -->
	                </div><!-- End .container -->
                </div><!-- End .cart -->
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
    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
</body>



</html>