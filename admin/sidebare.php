<div class="dlabnav">
            <div class="dlabnav-scroll">
				<ul class="metismenu" id="menu">
					<li>
					    <a class="" href="index.php" aria-expanded="false">
							<i class="fas fa-home" style="color:#fff;"></i>
							<span class="nav-text">Accueil</span>
						</a>
                    </li>
					<li>
					    <a class="" href="commandes.php" aria-expanded="false">
							<i class="fas fa-envelope" style="color:#fff;"></i>
							<span class="nav-text notification_dropdown">Commandes</span>
							        <span class="badge55">                                        <?php
                                                                            $req=$bdd->prepare("Select count(*) from commander where valider=0");
                                                                            $req->execute();
                                                                            
                                                                            while(($dns8= $req->fetch()) )
                                                                            {echo $dns8[0]; }?></span> 
    
						</a>
<style>
   
        .badge55 {
            background-color: #fd7e14;
            color: #fff;
            font-size: 0.75em;
            border-radius: 50%; /* Pour un badge circulaire */
            padding: 2px 6px; /* Ajustez la taille selon vos besoins */
            position: absolute;
            top: 0;
            right: 5px;
        }
    
</style>

                    </li>
					<li>
					    <a class="" href="electronic.php" aria-expanded="false">
							<i class="fas fa-shopping-bag" style="color:#fff;"></i>
							<span class="nav-text">Products</span>
						</a>
                    </li>
					<li>
					    <a class="" href="lunette-vue.php" aria-expanded="false">
							<i class="fas fa-glasses" style="color:#fff;"></i>
							<span class="nav-text">Lunette de vue</span>
						</a>
                    </li>
					<li>
					    <a class="" href="lunette-soleil.php" aria-expanded="false">
							<i class="fas fa-glasses" style="color:#fff;"></i>
							<span class="nav-text">Lunette de soleil</span>
						</a>
                    </li>
					<li>
					    <a class="" href="lentille.php" aria-expanded="false">
							<i class="fas fa-eye" style="color:#fff;"></i>
							<span class="nav-text">Lentille</span>
						</a>
                    </li>
					
					
					
					<li>
					    <a class="" href="marque.php" aria-expanded="false">
							<i class="fas fa-signature" style="color:#fff;"></i>
							<span class="nav-text">Marque soleil / vue</span>
						</a>
                    </li>
					
					<li>
					    <a class="" href="marque_lentille.php" aria-expanded="false">
							<i class="fas fa-signature" style="color:#fff;"></i>
							<span class="nav-text">Marque lentille</span>
						</a>
                    </li>
					<li>
					    <a class="" href="marque_elctro.php" aria-expanded="false">
							<i class="fas fa-signature" style="color:#fff;"></i>
							<span class="nav-text">Brand all</span>
						</a>
                    </li>
					<li>
					    <a class="" href="categelectro.php" aria-expanded="false">
							<i class="fas fa-box" style="color:#fff;"></i>
							<span class="nav-text">Category</span>
						</a>
                    </li>
					
					<li>
					    <a class="" href="materiau.php" aria-expanded="false">
							<i class="fas fa-scroll" style="color:#fff;"></i>
							<span class="nav-text">Materiau</span>
						</a>
                    </li>
					<li>
					    <a class="" href="forme.php" aria-expanded="false">
							<i class="fas fa-star" style="color:#fff;"></i>
							<span class="nav-text">Forme</span>
						</a>
                    </li>
					<li>
					    <a class="" href="couleur.php" aria-expanded="false">
							<i class="fas fa-palette" style="color:#fff;"></i>
							<span class="nav-text" >Couleur</span>
						</a>
                    </li>
					<li>
					    <a class="" href="conditionement.php" aria-expanded="false">
							<i class="fas fa-box" style="color:#fff;"></i>
							<span class="nav-text" >Conditionement</span>
						</a>
                    </li>
					<li>
					    <a class="" href="categorie-uv.php" aria-expanded="false">
							<i class="fas fa-wave-square" style="color:#fff;"></i>
							<span class="nav-text" >Categorie UV</span>
						</a>
                    </li>
					<li>
					    <a class="" href="verre_soleil.php" aria-expanded="false">
							<i class="fas fa-glasses" style="color:#fff;"></i>
							<span class="nav-text" >Type verre soleil</span>
						</a>
                    </li>
					
					
					

					
					
					
					

                </ul>

				
				<div class="copyright">
					<p><strong style="color:#fff;">Ecom project Admin</strong></p>
				</div>
			</div>
        </div>
