<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <header class="header header-14">
            <div class="header-top">
                <div class="container">
                    <div class="header-left">
                        <a href="tel:XXX XXX XXX"><i class="icon-phone"></i>Call: +XXX XXX XXX</a>
                    </div><!-- End .header-left -->

                    <div class="header-right">

                        <ul class="top-menu">
                            <li>
                                <a href="#">Links</a>
                                <ul class="menus">
                                    <li>
                                        <div class="header-dropdown">
                                            <a href="#">USD</a>
                                            <div class="header-menu">
                                                <ul>
                                                    <li><a href="#">Eur</a></li>
                                                    <li><a href="#">Usd</a></li>
                                                </ul>
                                            </div><!-- End .header-menu -->
                                        </div><!-- End .header-dropdown -->
                                    </li>
                                    <li>   
                                        <div class="header-dropdown">
                                            <a href="#">Engligh</a>
                                            <div class="header-menu">
                                            <ul>
        <li><a href="#" onclick="activateTranslation()">English</a></li>
        <li><a href="#" onclick="activateTranslation()">French</a></li>
        <li><a href="#" onclick="activateTranslation()">Spanish</a></li>
    </ul>

    <script>
        function activateTranslation() {
            // Trigger a mouse click event on a hidden translation button
            var translationButton = document.createElement('button');
            translationButton.setAttribute('translate', 'yes');
            translationButton.style.display = 'none';
            document.body.appendChild(translationButton);
            translationButton.click();
            document.body.removeChild(translationButton);
        }
    </script>
                                            </div><!-- End .header-menu -->
                                        </div><!-- End .header-dropdown -->
                                    </li>
                                    <li class="login">
                                        <a href="#signin-modal" data-toggle="modal">Sign in / Sign up</a>
                                    </li>
                                </ul>
                            </li>
                        </ul><!-- End .top-menu -->
                    </div><!-- End .header-right -->
                </div><!-- End .container -->
            </div><!-- End .header-top -->

            <div class="header-middle">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-auto col-lg-3 col-xl-3 col-xxl-2">
                            <button class="mobile-menu-toggler">
                                <span class="sr-only">Toggle mobile menu</span>
                                <i class="icon-bars"></i>
                            </button>
                            <a href="index.php" class="logo">
                                <img src="assets/images/logo.png" alt="EcomProject" width="170" >
                            </a>
                        </div><!-- End .col-xl-3 col-xxl-2 -->
                    
                        <div class="col col-lg-9 col-xl-9 col-xxl-10 header-middle-right">
                            <div class="row">
                                <div class="col-lg-8 col-xxl-4-5col d-none d-lg-block">


                                <style>
.suggestion-box {
    position: absolute;
    top: 100%;
    left: 0;
    z-index: 1000;
    width: 100%;
    max-height: 200px;
    background-color: #fff;
    border: 1px solid #ccc;
    border-top: none;
    overflow-y: auto;
    display: none;
    background: rgb(255, 255, 255);
    border: 1px solid rgba(255, 255, 255, 0.4);

}

.suggestion-item {
    padding: 10px;
    border-bottom: 1px solid #ccc;
    cursor: pointer;
}

.suggestion-item img {
    max-width: 500px;
    height: auto;
}

.suggestion-item:hover {
    background-color: #f5f5f5;
}

    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                    <div class="header-search header-search-extended header-search-visible header-search-no-radius">
                                        <a href="#" class="search-toggle" role="button"><i class="icon-search"></i></a>
                                        <form action="#" method="get">
                                            <div class="header-search-wrapper search-wrapper-wide">

                                                

                                                <label for="q" class="sr-only">Search</label>



                                                <input type="search" class="form-control" name="q" id="q" placeholder="Search product ..." required autocomplete="off">
                                                <div id="suggestion-box" class="suggestion-box"></div>
                                                <button class="btn btn-primary" type="submit"><i class="icon-search"></i></button>

                                            </div><!-- End .header-search-wrapper -->
                                        </form>
                                    </div><!-- End .header-search -->
                                     <!-- Hidden product data -->
    <div id="hidden-products" style="display: none;">
    <?php
                                                                                                                                           
                                                                                                                                           $req10021 = $bdd->prepare("SELECT * FROM electronique");
                                                                                                                                          
                                                                                                                                           $req10021->execute();                  
                                                                                                                                           while(($dns545= $req10021->fetch()) )
                                                                                                                                          {
                                                                                                                                          
                                                                                                                                           
                                                                                                                                          
                                                                                                                                       ?>
        <div class="product" style="background: transparent;margin-top:19px;">
            <a href="product2.php?dns=<?php echo $dns545[0];?>&cat=<?php echo $dns545[14];?>"><img src="assets/images/ecomproject/<?php echo $dns545[6];?>" width="60" alt="<?php echo $dns545[2];?>"></a>
            <div class="product-info" style="margin-left:10px;">
                <div class="product-name" ><?php echo $dns545[1];?></div>
                <div class="product-price" ><a href="product2.php?dns=<?php echo $dns545[0];?>&cat=<?php echo $dns545[14];?>" style="color:#000!important"><?php echo $dns545[1];?></a></div>
                <div class="product-price" style="margin-top:-7px;">
                    <?php if($dns545[10]==0) echo $dns545[5]." DA"; else echo $dns545[11]." DA";?>
                </div>
            </div>
        </div>
        <?php }?>
    <?php
                                                                                                                                           
                                                                                                                                           $req1002 = $bdd->prepare("SELECT * FROM produit");
                                                                                                                                          
                                                                                                                                           $req1002->execute();                  
                                                                                                                                           while(($dns777= $req1002->fetch()) )
                                                                                                                                          {
                                                                                                                                          
                                                                                                                                           
                                                                                                                                          
                                                                                                                                       ?>
        <div class="product" style="background: transparent;margin-top:19px;">
            <a href="product.php?dns=<?php echo $dns777[0];?>&cat=<?php echo $dns777[13];?>"><img src="assets/images/lunettes/<?php echo $dns777[9];?>" width="60" alt="<?php echo $dns777[1];?>"></a>
            <div class="product-info" style="margin-left:10px;">

                <div class="product-name" ><?php echo $dns777[1];?></div>
                <div class="product-price" ><a href="product.php?dns=<?php echo $dns777[0];?>&cat=<?php echo $dns777[13];?>" style="color:#000!important"><?php echo $dns777[1];?></a></div>
                <div class="product-price" style="margin-top:-7px;">
                    <?php if($dns777[15]==0) echo $dns777[3]." DA"; else echo $dns777[16]." DA";?>
                </div>
            </div>
        </div>
        <?php }?>
        
       

        <?php
                                                                                                                                           
                                                                                                                                           $req100251 = $bdd->prepare("SELECT * FROM lentille");
                                                                                                                                          
                                                                                                                                           $req100251->execute();                  
                                                                                                                                           while(($dns5045= $req100251->fetch()) )
                                                                                                                                          {
                                                                                                                                          
                                                                                                                                           
                                                                                                                                          
                                                                                                                                       ?>
        <div class="product" style="background: transparent;margin-top:19px;">
            <a href="lentille_product.php?dns=<?php echo $dns5045[0];?>"><img src="assets/images/lunettes/<?php echo $dns5045[5];?>" width="60" alt="<?php echo $dns5045[1];?>"></a>
            <div class="product-info" style="margin-left:10px;">
                <div class="product-name" ><?php echo $dns5045[1];?></div>
                <div class="product-price" ><a href="lentille_product.php?dns=<?php echo $dns5045[0];?>" style="color:#000!important"><?php echo $dns5045[1];?></a></div>
                <div class="product-price" style="margin-top:-7px;">
                    <?php if($dns5045[8]==0) echo $dns5045[6]." DA"; else echo $dns5045[9]." DA";?>
                </div>
            </div>
        </div>
        <?php }?>
        
    </div>
                 <script>
                    document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('q');
    const suggestionBox = document.getElementById('suggestion-box');
    const hiddenProducts = document.getElementById('hidden-products');
    const products = hiddenProducts.getElementsByClassName('product');

    // Function to filter and display products based on the user's input
    function filterAndDisplayProducts(query) {
        suggestionBox.innerHTML = '';

        const matchingProducts = Array.from(products).filter(product => {
            const productName = product.querySelector('.product-name').textContent.toLowerCase();
            return productName.includes(query);
        });

        if (matchingProducts.length > 0) {
            matchingProducts.forEach(product => {
                const clone = product.cloneNode(true);
                clone.style.display = 'flex';
                suggestionBox.appendChild(clone);
            });

            suggestionBox.style.display = 'block';
        } else {
            suggestionBox.style.display = 'none';
        }
    }

    // Display all products when the input field is focused
    input.addEventListener('focus', function () {
        filterAndDisplayProducts('');
    });

    // Filter products as the user types
    input.addEventListener('input', function () {
        const query = this.value.toLowerCase();
        filterAndDisplayProducts(query);
    });

    // Hide suggestion box when clicking outside of it
    document.addEventListener('click', function (e) {
        if (!suggestionBox.contains(e.target) && e.target !== input) {
            suggestionBox.style.display = 'none';
        }
    });
});

                 </script>    
                                </div><!-- End .col-xxl-4-5col -->

                                <div class="col-lg-4 col-xxl-5col d-flex justify-content-end align-items-center">
                                    <div class="header-dropdown-link">
                                        <div class="dropdown cart-dropdown">
                                            <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static">
                                                <i class="icon-shopping-cart"></i>
                                                <span class="cart-count">
                                                <?php
if (isset($_SESSION['panier']) && isset($_SESSION['panier']['libelleProduit'])) {
    $nbArticles = count($_SESSION['panier']['libelleProduit']);
    echo $nbArticles;
} else {
    $nbArticles = 0; // Valeur par défaut si le panier ou l'indice 'libelleProduit' n'est pas défini
    echo $nbArticles;
}
?> 
                                                </span>
                                                <span class="cart-txt">Cart</span>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-right">
                                                <div class="dropdown-cart-products">
                                                <?php
if($nbArticles!=0) 
                    {
                        ?>
                                <?php

                    for ($i=0 ;$i < $nbArticles ; $i++)
                    {
                        ?>
                                                    <div class="product">
                                                        <div class="product-cart-details">
                                                            <h4 class="product-title" >
                                                            <a href="product.php?dns=<?php $pieces = explode('_', $_SESSION['panier']['idGlobalProduit'][$i]); echo $pieces[0]; ?>" style="color: #000;font-weight:400;"><?php echo  $_SESSION['panier']['libelleProduit'][$i];  ?></a>
                                                            </h4>

                                                            <span class="cart-product-info">
                                                                <span class="cart-product-qty">
                                                                <?php echo  $_SESSION['panier']['qteProduit'][$i];  ?></span>
                                                                x <?php echo  $_SESSION['panier']['prixProduit'][$i]." DA";  ?>
                                                            </span>
                                                        </div><!-- End .product-cart-details -->

                                                        <figure class="product-image-container">
                                                            <a href="product.php?dns=<?php $pieces = explode('_', $_SESSION['panier']['idGlobalProduit'][$i]); echo $pieces[0]; ?>" class="product-image">
                                                                <img src="assets/images/ecomproject/<?php echo strval($_SESSION['panier']['imgProduit'][$i]);?>" alt="product">
                                                            </a>
                                                        </figure>
                                                        <a href="#" id="<?php echo $i; ?>" class="btn-remove" title="Supprimer Produit" data-product-index="<?php echo $_SESSION['panier']['idGlobalProduit'][$i]; ?>"><i class="icon-close" style="color:#000;"></i></a>
                                                        <script>
    $(document).ready(function () {
        $('#<?php echo $i; ?>').on('click', function (e) {
            e.preventDefault();
            var productIndex = $(this).data('product-index');

            $.ajax({
                type: 'POST',
                url: 'supprimer_produit.php', // Replace with the actual URL of your removal script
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
                                    </div><!-- End .product -->

                                    <?php
                                    }
                                    ?>

                                                   
                                                </div><!-- End .cart-product -->

                                                <div class="dropdown-cart-total">
                                                    <span style="color:#000;font-weight:500;">Total</span>

                                                    <span class="cart-total-price" style="color:rgb(233, 156, 79);font-weight:500;">
                                                    <?php
                                                        $total=0;
                                                            for ($i=0 ;$i < $nbArticles ; $i++)

                                                            {
                                                            $total+=  $_SESSION['panier']['prixProduit'][$i]*$_SESSION['panier']['qteProduit'][$i];
                                                            }
                                                            echo $total."  DA";



                                                                ?>
                                                    </span>
                                                </div><!-- End .dropdown-cart-total -->

                                                <div class="dropdown-cart-action">
                                                    <a href="cart.php" class="btn btn-primary">View Cart</a>
                                                    <a href="checkout.php" class="btn btn-outline-primary-2"><span style="color:#000">Checkout</span><i class="icon-long-arrow-right"></i></a>
                                                </div><!-- End .dropdown-cart-total -->
                                <?php
                                    } else {
                                    ?>
                                    <div class="dropdown-cart-total" style="color: #000;display:flex;justify-content:center;align-items:center;">
                                      <span >No Items Available</span>
                                    </div><!-- End .dropdown-cart-total -->
                                    <?php
                                    } 
                                    ?>
                                            </div><!-- End .dropdown-menu -->
                                        </div><!-- End .cart-dropdown -->
                                    
                                    </div>
                                </div><!-- End .col-xxl-5col -->
                            </div><!-- End .row -->
                        </div><!-- End .col-xl-9 col-xxl-10 -->
                    </div><!-- End .row -->
                </div><!-- End .container-fluid -->
            </div><!-- End .header-middle -->
            
            <div class="header-bottom sticky-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-auto col-lg-3 col-xl-3 col-xxl-2 header-left">
                            <div class="dropdown category-dropdown show" data-visible="true">
                                <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static" title="Browse Categories">
                                    Browse Categories
                                </a>

                                <div class="dropdown-menu show" id="showandhide">
                                    <nav class="side-nav">
                                        <ul class="menu-vertical">
                                            <li class="megamenu-container">
                                                <a class="" href="electro.php"><i class="icon-laptop"></i>Electronics</a>

                                               
                                            </li>
                                            <li class="megamenu-container">
                                                <a class="" href="fourniture.php"><i class="icon-couch"></i>Furniture</a>

                                                
                                            </li>
                                            <li class="megamenu-container">
                                                <a  href="lunette-de-vue.php"><i class="icon-eye"></i>Vision Care</a>
                                            </li>
                                            <li class="megamenu-container">
                                                <a  href="lunette-de-soleil.php"><i class="icon-eye"></i>Sun Glasses</a>
                                            </li>
                                            <li class="megamenu-container">
                                                <a  href="lentille.php"><i class="icon-eye"></i>Lense Contact</a>
                                            </li>
                                            <li class="megamenu-container">
                                                <a class="" href="cloth.php"><i class="icon-tshirt"></i>Clothing</a>

                                                
                                            </li>
                                            <li><a href="shoes.php"><i class="icon-shoe-prints"></i>Shoes & Boots</a></li>
                                            <li><a href="tv.php"><i class="icon-tv"></i>TV & Audio</a></li>
                                            <li><a href="bag.php"><i class="icon-shopping-bag"></i>Backpack & Bag</a></li>
                                            <li><a href="gift.php"><i class="icon-gift"></i>Gift Ideas</a></li>
                                        </ul><!-- End .menu-vertical -->
                                    </nav><!-- End .side-nav -->
                                </div><!-- End .dropdown-menu -->
                            </div><!-- End .category-dropdown -->
                        </div><!-- End .col-xl-3 col-xxl-2 -->

                        <div class="col col-lg-6 col-xl-6 col-xxl-8 header-center">
                            <nav class="main-nav">
                                <ul class="menu sf-arrows">
                                    <li class="megamenu-container active">
                                        <a href="index.php">Home</a>

                                       
                                    </li>
                                   
                                    <li>
                                        <a href="admin/index.php" >Become a Seller</a> 
                                    </li>
                                    <li>
                                        <a href="login.php">Login / Sign in</a> 
                                    </li>
                                    <li>
                                        <a href="cart.php">View Cart</a> 
                                    </li>
                                    
                                </ul><!-- End .menu -->
                            </nav><!-- End .main-nav -->
                        </div><!-- End .col-xl-9 col-xxl-10 -->

                        <div class="col col-lg-3 col-xl-3 col-xxl-2 header-right">
                            <i class="la la-lightbulb-o"></i><p>Clearance Up to 25% Off</span></p>
                        </div>
                    </div><!-- End .row -->
                </div><!-- End .container-fluid -->
            </div><!-- End .header-bottom -->
        </header><!-- End .header -->














