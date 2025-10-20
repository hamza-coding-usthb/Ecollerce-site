<!-- Mobile Menu -->
<div class="mobile-menu-overlay"></div><!-- End .mobil-menu-overlay -->

<div class="mobile-menu-container mobile-menu-dark" style="background: rgba(255, 255, 255, 0.05);border: 1px solid rgba(255, 255, 255, 0.4);backdrop-filter: blur(6px);">
    <div class="mobile-menu-wrapper">
        <span class="mobile-menu-close"><i class="icon-close"></i></span>

        <form action="#" method="get" class="mobile-search">
            <label for="mobile-search" class="sr-only">Search</label>
            <input type="search" class="form-control" name="mobile-search" id="mobile-search" placeholder="Rechercher monture ..." required autocomplete="off">
            <div id="suggestion-box2" class="suggestion-box2"></div>
            <button class="btn btn-primary" type="submit"><i class="icon-search"></i></button>
        </form>
         <!-- Hidden product data -->
    <div id="hidden-products2" style="display: none;">
    <?php
                                                                                                                                           
                                                                                                                                           $req1002 = $bdd->prepare("SELECT * FROM produit");
                                                                                                                                          
                                                                                                                                           $req1002->execute();                  
                                                                                                                                           while(($dns777= $req1002->fetch()) )
                                                                                                                                          {
                                                                                                                                          
                                                                                                                                           
                                                                                                                                          
                                                                                                                                       ?>
        <div class="product2" style="background: transparent;margin-top:19px;">
            <a href="product.php?dns=<?php echo $dns777[0];?>" ><img src="assets/images/ecomproject/<?php echo $dns777[9];?>" width="55" alt="<?php echo $dns777[1];?>"></a>
            <div class="product-info" style="margin-left:10px;">
                <div class="product-name2" ><a href="product.php?dns=<?php echo $dns777[0];?>" style="color:#000!important;font-size:13px;"><?php echo $dns777[1];?></a></div>
                <div class="product-price" >
                    <?php if($dns777[15]==0) echo $dns777[3]." DA"; else echo $dns777[16]." DA";?>
                </div>
            </div>
        </div>
        <?php }?>
        
        <?php
                                                                                                                                           
                                                                                                                                           $req10021 = $bdd->prepare("SELECT * FROM lunette_sport");
                                                                                                                                          
                                                                                                                                           $req10021->execute();                  
                                                                                                                                           while(($dns545= $req10021->fetch()) )
                                                                                                                                          {
                                                                                                                                          
                                                                                                                                           
                                                                                                                                          
                                                                                                                                       ?>
        <div class="product2" style="background: transparent;margin-top:19px;">
            <a href="product_sport.php?dns=<?php echo $dns545[0];?>"><img src="assets/images/ecomproject/<?php echo $dns545[4];?>" width="55" alt="<?php echo $dns545[1];?>"></a>
            <div class="product-info" style="margin-left:10px;">
                <div class="product-name2" ><a href="product_sport.php?dns=<?php echo $dns545[0];?>" style="color:#000!important"><?php echo $dns545[1];?></a></div>

                <div class="product-price" >
                    <?php if($dns545[10]==0) echo $dns545[2]." DA"; else echo $dns545[11]." DA";?>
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
        <div class="product2" style="background: transparent;margin-top:19px;">
            <a href="lentille_product.php?dns=<?php echo $dns5045[0];?>"><img src="assets/images/ecomproject/<?php echo $dns5045[5];?>" width="55" alt="<?php echo $dns5045[1];?>"></a>
            <div class="product-info" style="margin-left:10px;">
                <div class="product-name2" ><a href="lentille_product.php?dns=<?php echo $dns5045[0];?>" style="color:#000!important"><?php echo $dns5045[1];?></a></div>
                <div class="product-price" >
                    <?php if($dns5045[8]==0) echo $dns5045[6]." DA"; else echo $dns5045[9]." DA";?>
                </div>
            </div>
        </div>
        <?php }?>
        </div>
        <style>
.mobile-search {
    position: relative; 
}

.suggestion-box2 {
    position: absolute;
    top: 100%;
    left: 0;
    z-index: 1000;
    width: 85.5%; 
    margin-left:20px;
    max-height: 200px;
    background-color: #fff;
    border: 1px solid #ccc;
    border-top: none;
    overflow-y: auto;
    display: none;
    background: rgb(255, 255, 255);
    border: 1px solid rgba(255, 255, 255, 0.4);
}

/* Rest of your styles... */

</style>

<!-- Your HTML code remains the same -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('mobile-search');
    const suggestionBox = document.getElementById('suggestion-box2');
    const hiddenProducts = document.getElementById('hidden-products2');
    const products = hiddenProducts.getElementsByClassName('product2');

    // Function to filter and display products based on the user's input
    function filterAndDisplayProducts(query) {
        suggestionBox.innerHTML = '';

        const matchingProducts = Array.from(products).filter(product => {
            const productName = product.querySelector('.product-name2').textContent.toLowerCase();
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

        <nav class="mobile-nav">
            <ul class="mobile-menu">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="about.php">A propos</a></li>
                <li><a href="categorie.php">Catégorie</a></li>
                <li>
                    <a href="lunette-de-vue.php">ecomproject de vue</a>

                    <ul>
                        <li>
                            <a href="#">CATÉGORIES</a>
                            <ul>
                            <?php
                                  $req818=$bdd->prepare("Select * from genre");
                                  $req818->execute();
                                  $i=1;
                                  while(($dns818= $req818->fetch()) )
                                  {                         
                      
                           
                                                $genres = array($dns818[0]); 
                                                $url = 'lunette-de-vue.php?genre%5B%5D=' . implode('&genre%5B%5D=', $genres);
                                                ?>
                                <li><a href="<?php echo $url;?>">ecomproject de vue <?php echo $dns818[1]; ?></a></li>
                                <?php }?>
                            </ul>
                        </li>
                        <li>
                            <a href="#">Form</a>
                            <ul>
                            <?php
                                                            $req818 = $bdd->prepare("SELECT * FROM form where id in(SELECT idform from produit where type_menture=0 )");
                                                            $req818->execute();
                                                            $i = 1;

                                                            while (($dns818 = $req818->fetch()) && $i <= 7) {
                                                                $formes = array($dns818[0]); 
                                                                $url = 'lunette-de-vue.php?form%5B%5D=' . implode('&form%5B%5D=', $formes);
                                                            ?>
                                <li><a href="<?php echo $url;?>"><?php echo $dns818[1]; ?></a></li>
                                <?php
                                                                $i++;
                                                            }
                                                            ?>
                            </ul>
                        </li>
                        <li>
                            <a href="#">Marque</a>
                            <ul>
                            <?php
                                                            $req818 = $bdd->prepare("SELECT * FROM marque where id in(SELECT id_marque from produit where type_menture=0 )");
                                                            $req818->execute();
                                                            $i = 1;

                                                            while (($dns818 = $req818->fetch()) && $i <= 10) {
                                                                $marques = array($dns818[0]); 
                                                                $url = 'lunette-de-vue.php?marque%5B%5D=' . implode('&marque%5B%5D=', $marques);
                                                            ?>
                                <li><a href="<?php echo $url;?>"><?php echo $dns818[1]; ?></a></li>
                                <?php
                                                                $i++;
                                                            }
                                                            ?>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="lunette-de-soleil.php">ecomproject de soleil</a>

                    <ul>
                        <li>
                            <a href="#">CATÉGORIES</a>
                            <ul>
                            <?php
                                  $req818=$bdd->prepare("Select * from genre");
                                  $req818->execute();
                                  $i=1;
                                  while(($dns818= $req818->fetch()) )
                                  {                         
                      
                           
                                                $genres = array($dns818[0]); 
                                                $url = 'lunette-de-soleil.php?genre%5B%5D=' . implode('&genre%5B%5D=', $genres);
                                                ?>
                                <li><a href="<?php echo $url;?>">ecomproject de soleil <?php echo $dns818[1]; ?></a></li>
                                <?php }?>
                            </ul>
                        </li>
                        <li>
                            <a href="#">Form</a>
                            <ul>
                            <?php
                                                            $req818 = $bdd->prepare("SELECT * FROM form where id in(SELECT idform from produit where type_menture=1 )");
                                                            $req818->execute();
                                                            $i = 1;

                                                            while (($dns818 = $req818->fetch()) && $i <= 7) {
                                                                $formes = array($dns818[0]); 
                                                                $url = 'lunette-de-soleil.php?form%5B%5D=' . implode('&form%5B%5D=', $formes);
                                                            ?>
                                <li><a href="<?php echo $url;?>"><?php echo $dns818[1]; ?></a></li>
                                <?php
                                                                $i++;
                                                            }
                                                            ?>
                            </ul>
                        </li>
                        <li>
                            <a href="#">Marque</a>
                            <ul>
                            <?php
                                                            $req818 = $bdd->prepare("SELECT * FROM marque where id in(SELECT id_marque from produit where type_menture=1 )");
                                                            $req818->execute();
                                                            $i = 1;

                                                            while (($dns818 = $req818->fetch()) && $i <= 10) {
                                                                $marques = array($dns818[0]); 
                                                                $url = 'lunette-de-soleil.php?marque%5B%5D=' . implode('&marque%5B%5D=', $marques);
                                                            ?>
                                <li><a href="<?php echo $url;?>"><?php echo $dns818[1]; ?></a></li>
                                <?php
                                                                $i++;
                                                            }
                                                            ?>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="lentille.php">Lentilles</a>

                    <ul>
                        <li>
                            <a href="#">Type de correction</a>
                            <ul>
                            <?php
                                  $req818=$bdd->prepare("Select * from type_correction");
                                  $req818->execute();
                                  $i=1;
                                  while(($dns818= $req818->fetch()) )
                                  {                         
                                    $typecorrections = array($dns818[0]); 
                                    $url = 'lentille.php?typecorrection%5B%5D=' . implode('&typecorrection%5B%5D=', $typecorrections);
                      
                           ?>
                                <li><a href="<?php echo $url;?>">Lentilles <?php echo $dns818[1]; ?></a></li>
                                <?php }?>
                            </ul>
                        </li>
                        <li>
                            <a href="#">Durée de port</a>
                            <ul>
                            <?php
                                                            $req818 = $bdd->prepare("SELECT * FROM periodicite ");
                                                            $req818->execute();
                                                            

                                                            while (($dns818 = $req818->fetch())) {
                                                                $periodicites = array($dns818[0]); 
                                                                $url = 'lentille.php?periodicite%5B%5D=' . implode('&periodicite%5B%5D=', $periodicites);
                                                            ?>
                                <li><a href="<?php echo $url;?>"><?php echo $dns818[1]; ?></a></li>
                                <?php
                                                             
                                                            }
                                                            ?>
                            </ul>
                        </li>
                        <li>
                            <a href="#">Produits d'entretien</a>
                            <ul>
                            <?php
                                                            $req818 = $bdd->prepare("SELECT * FROM produit_entr ");
                                                            $req818->execute();
                                                            $i = 1;

                                                            while (($dns818 = $req818->fetch()) && $i <= 5) {
                                                                $produit_entres = array($dns818[0]); 
                                                                $url = 'product_entretien.php?produit_entre%5B%5D=' . implode('&produit_entre%5B%5D=', $produit_entres);
                                                            ?>
                                <li><a href="<?php echo $url;?>"><?php echo $dns818[1]; ?></a></li>
                                <?php
                                                                $i++;
                                                            }
                                                            ?>
                            </ul>
                        </li>
                        <li>
                            <a href="#">Marque</a>
                            <ul>
                            <?php
                                                            $req818 = $bdd->prepare("SELECT * FROM produit_entr ");
                                                            $req818->execute();
                                                            $i = 1;

                                                            while (($dns818 = $req818->fetch()) && $i <= 5) {
                                                                $produit_entres = array($dns818[0]); 
                                                                $url = 'product_entretien.php?produit_entre%5B%5D=' . implode('&produit_entre%5B%5D=', $produit_entres);
                                                            ?>
                                <li><a href="<?php echo $url;?>">Lentilles <?php echo $dns818[1]; ?></a></li>
                                <?php
                                                                $i++;
                                                            }
                                                            ?>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="lunette-sport.php">Sport</a>

                    <ul>
                        <li>
                            <a href="#">Activité sportives</a>
                            <ul>
                            <?php
                                                            $req818 = $bdd->prepare("SELECT * FROM lunette_sport ");
                                                            $req818->execute();
                                                            $i = 1;

                                                            while (($dns818 = $req818->fetch()) && $i <= 10) {
                                                                $nomsports = array($dns818[1]); 
                                                                $url = 'lunette-sport.php?nomsport%5B%5D=' . implode('&nomsport%5B%5D=', $nomsports);
                                                            ?>
                                <li><a href="<?php echo $url;?>">ecomproject <?php echo $dns818[1]; ?></a></li>
                                <?php $i++; }?>
                            </ul>
                        </li>
                        
                    </ul>
                </li>
                <li>
                   <a href="product_verres.php" class="sf-with-ul">Verres</a>
                </li>
                <li>
                   <a href="product_entretien.php" class="sf-with-ul">Produit D'entretien</a>
                </li>
                <li><a href="contact.php">Contact</a></li>
                
            </ul>
        </nav><!-- End .mobile-nav -->

        <div class="social-icons">
            <a href="https://www.facebook.com/people/optic-ouali-draria-%D9%88%D8%A7%D9%84%D9%8A-%D9%84%D9%84%D9%86%D8%B8%D8%A7%D8%B1%D8%A7%D8%AA/100094114894584/" class="social-icon" target="_blank" title="Facebook"><i class="icon-facebook-f"></i></a>
            <a href="https://www.instagram.com/optic_ouali_draria/" class="social-icon" target="_blank" title="Instagram"><i class="icon-instagram"></i></a>
        </div>
    </div><!-- End .mobile-menu-wrapper -->
</div><!-- End .mobile-menu-container -->