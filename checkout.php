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
  
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/plugins/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="assets/css/plugins/magnific-popup/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/plugins/nouislider/nouislider.css">
    <!-- Main CSS File -->
    <link rel="stylesheet" href="assets/css/style.css">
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

<body style="background:#f0f0f0;">

    <div class="page-wrapper">
    <?php include_once 'header.php';  ?> 

        <main class="main" >
            <div class="intro-slider-container mb-0">
                <div class="intro-slider owl-carousel owl-theme owl-nav-inside owl-light" data-toggle="owl" data-owl-options='{"nav": false, "dots": false}'>
                    <div class="intro-slide" style="background-image: url(assets/images/lunettes/p15.jpg);">
                        <div class="container intro-content text-center" style="margin-top: 200px;">
                            <h1 class="intro-title text-white" >Checkout Section </h1><!-- End .intro-title -->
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
            <nav aria-label="breadcrumb" class="breadcrumb-nav">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" style="color: #000;font-size: 18px;">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #c96;font-size: 18px;">Checkout</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
            	<div class="checkout">
	                <div class="container">
            			<form action="index.php" method="post" enctype="multipart/form-data">
		                	<div class="row">
		                		<div class="col-lg-7">
		                			<h2 class="checkout-title" style="font-size: 28px;">Billing information</h2><!-- End .checkout-title -->
		                				<div class="row">
		                					<div class="col-sm-6">
		                						<label style="text-transform: uppercase;letter-spacing: 1px;">Last Name <span style="color:#c96;">*</span></label>
		                						<input name="nom" type="text" id="nom" class="form-control" required style=" border: 1px solid rgba(0, 0, 0, 0.1);padding: 15px;" placeholder="Enter your Last name">
		                					</div><!-- End .col-sm-6 -->

		                					<div class="col-sm-6">
		                						<label style="text-transform: uppercase;letter-spacing: 1px;">first name <span style="color:#c96;">*</span></label>
		                						<input name="prenom" type="text" id="prenom" class="form-control" required style=" border: 1px solid rgba(0, 0, 0, 0.1);padding: 15px;" placeholder="Enter your first name">
		                					</div><!-- End .col-sm-6 -->
		                				</div><!-- End .row -->

	            						<label style="text-transform: uppercase;letter-spacing: 1px;">Address <span style="color:#c96;">*</span></label>
	            						<input type="text" name="adresse" id="adresse" class="form-control" required style=" border: 1px solid rgba(0, 0, 0, 0.1);padding: 15px;" placeholder="Enter your votre Address">

	            						<label style="text-transform: uppercase;letter-spacing: 1px;">Wilaya <span style="color:#c96;">*</span></label>
	            						<input type="text" name="wilaya" id="wilaya" class="form-control" required style=" border: 1px solid rgba(0, 0, 0, 0.1);padding: 15px;" placeholder="wilaya">

	            						<div class="row">
		                					<div class="col-sm-6">
		                						<label style="text-transform: uppercase;letter-spacing: 1px;">Phone Number <span style="color:#c96;">*</span></label>
		                						<input type="tel" name="telephone" id="telephone" class="form-control" required style=" border: 1px solid rgba(0, 0, 0, 0.1);padding: 15px;"  placeholder="+213" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
		                					</div><!-- End .col-sm-6 -->

		                					<div class="col-sm-6">
		                						<label style="text-transform: uppercase;letter-spacing: 1px;">ZIP code <span style="color:#c96;">*</span></label>
		                						<input type="text" name="codepostal" id="codepostal" class="form-control" required style=" border: 1px solid rgba(0, 0, 0, 0.1);padding: 15px;" placeholder="Insert your ZIP code" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
		                					</div><!-- End .col-sm-6 -->
		                				</div><!-- End .row -->
                                        
	            						<div class="row" style="margin-bottom:10px;">
                                            <div class="col-sm-6">
                                                <label style="text-transform: uppercase;letter-spacing: 1px;">Email address <span style="color:#c96;">*</span></label>
	        							        <input type="email" name="email" id="email" class="form-control" required style=" border: 1px solid rgba(0, 0, 0, 0.1);padding: 15px;" placeholder="example@gmail.com">
		                					</div><!-- End .col-sm-6 -->
                                            <div class="col-sm-6">
                                                <label style="text-transform: uppercase;letter-spacing: 1px;">Select your delivery location <span style="color:#c96;">*</span></label>
                                                <select name="livraison"  style=" border: 1px solid rgba(0, 0, 0, 0.1);padding: 8px; width:100%;font-weight:300;" required>
                                                    <option style="color: black;display:none;" selected="" disabled >Select..</option>
                                                    <option value="0" style="color: black;">Store</option>
                                                    <option value="1" style="color: black;">Delivery</option>

                                                </select>
		                					</div><!-- End .col-sm-6 -->
		                				</div><!-- End .row -->
                                        


                                                                                            
                                        <label style="text-transform: uppercase;letter-spacing: 1px;">Scan your prescription (optional)</label>
                                        <input type="file" name="img1" class="form-control-file" style=" border: 1px solid rgba(255, 0, 0, 0.1);" accept=".jpg, .png, .jpeg">
                                                
	<br>
	                					<label style="text-transform: uppercase;letter-spacing: 1px;">Order notes (optional)</label>
	        							<textarea class="form-control" name="descr" cols="30" rows="4" placeholder="Please provide any additional information regarding your order here." style=" border: 1px solid rgba(0, 0, 0, 0.1);padding: 15px;"></textarea>
		                		</div><!-- End .col-lg-9 -->
		                		<aside class="col-lg-5">
		                			<div class="summary" >
		                				<h3 class="summary-title" style="font-size: 27px;">Your Order</h3><!-- End .summary-title -->

		                				<table class="table table-summary">
		                					<thead>
		                						<tr>
		                							<th style="">Product</th>
		                							<th style="">Total</th>
		                						</tr>
		                					</thead>

		                					<tbody>

                                    <?php

for ($i=0 ;$i < $nbArticles ; $i++)
{
    ?>
		                						<tr>
		                							<td><a href="#" style="color: #000;font-weight: 300;font-size: 16px;line-height: 1.8;"><?php echo  $_SESSION['panier']['libelleProduit'][$i];  ?></a></td>
		                							<td style="color: #c96;font-size: 18px;"><?php echo  $_SESSION['panier']['prixProduit'][$i]." DA";  ?></td>
		                						</tr>
                                        
                                                <?php
                                    }
                                    ?>
		                						<tr class="summary-subtotal">
		                							<td style="font-weight: 500;font-size: 20px;line-height: 1.8;">Subtotal :</td>
		                							<td style="font-size: 18px;">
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
		                						
		                						<tr class="summary-total">
		                							<td style="font-weight: 500;font-size: 20px;line-height: 1.8;">Total :</td>
		                							<td style="font-size: 18px;">                                                  <?php
                            $total=0;
                                  for ($i=0 ;$i < $nbArticles ; $i++)

                                  {
                                  $total+=  $_SESSION['panier']['prixProduit'][$i]*$_SESSION['panier']['qteProduit'][$i];
                                }
                                echo $total."  DA";



                                    ?></td>
		                						</tr><!-- End .summary-total -->
		                					</tbody>
		                				</table><!-- End .table table-summary -->

		                				

										   
										</div><!-- End .accordion -->
                                        <input type="hidden" id="orderDate" name="orderDate">

		                				<button type="submit" id="btncommande" name="okcommande" class="btn btn-outline-primary-2 btn-order btn-block" style="border-radius: 25px;padding:1.85rem 1.5rem;border-color: #ffaa17;">
		                					<span class="btn-text" style="color: #1d1d1d;font-weight: 600;text-transform: uppercase;font-size: 15px;">CONFIRM ORDER</span>
		                					<span class="btn-hover-text" style="color: #1d1d1d;font-weight: 600;text-transform: uppercase;font-size: 15px;">CONFIRM ORDER</span>
		                				</button>
                                        <div id="paypal-button-container" class="mt-2"></div>
		                			</div><!-- End .summary -->
		                		</aside><!-- End .col-lg-3 -->
		                	</div><!-- End .row -->
            			</form>
	                </div><!-- End .container -->
                </div><!-- End .checkout -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->

        
        
        <?php include_once 'footer.php'; ?>
    </div><!-- End .page-wrapper -->
    <button id="scroll-top" title="Back to Top" style="border-radius: 25px"><i class="icon-arrow-up" style="color: #1d1d1d;"></i></button>
    <?php include_once 'mobile-nav.php'; ?>
    <script>
  document.addEventListener("DOMContentLoaded", function() {
    var submitButton = document.getElementById("btncommande");
    var orderDateField = document.getElementById("orderDate");

    submitButton.addEventListener("click", function() {
      // Get the current date and time
      var currentDate = new Date();
      currentDate.setSeconds(currentDate.getSeconds() + 3600);
      // Format the date as you prefer (e.g., YYYY-MM-DD HH:MM:SS)
      var formattedDate = currentDate.toISOString().slice(0, 19).replace("T", " ");

      // Set the formatted date as the value of the hidden input field
      orderDateField.value = formattedDate;
    });
  });
</script>

    <!-- Plugins JS File -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.hoverIntent.min.js"></script>
    <script src="assets/js/jquery.waypoints.min.js"></script>
    <script src="assets/js/superfish.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
    <script src="https://www.paypal.com/sdk/js?client-id=ASp6NVCsObJFki5U4vD4IikElNMDm01TOrI0Co-28-PE7hKYNoMTP6zbr4-KpLeV19k27HRV1hVSjP9q&currency=USD"></script>

    <script>
        
        paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '0.01' // Sample amount
                        }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(orderData) {
                    console.log('Capture result:', orderData);
                    console.log('JSON stringified orderData:', JSON.stringify(orderData, null, 2));
                    const transaction = orderData.purchase_units[0].payments.captures[0];
                    console.log('Transaction:', transaction);
                    alert('Transaction completed! Check console for details.');
                    // Call your server to save transaction details
                });
            }
        }).render('#paypal-button-container');
    </script>
</body>



</html>