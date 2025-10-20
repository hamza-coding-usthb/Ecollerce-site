<?php

session_start();
include_once 'fonction.php';
$bdd=bdd();
error_reporting(E_ALL); // Active toutes les erreurs PHP
ini_set('display_errors', 1); // Affiche les erreurs à l'écran
if (isset($_POST['ok'])) {

    $nom= $_POST['nom'];
    $marque= $_POST['marque'];
    $genre= $_POST['genre'];
    $form= $_POST['form'];
    $prix= $_POST['prix'];
    $couleur= $_POST['couleur'];
    $materiau= $_POST['materiau'];
    $promotion= $_POST['promotion'];
    $prix_red= $_POST['prix_red'];
    $descr=$_POST['descr'];
	$adaptable=$_POST['adaptable'];
    $categuv=$_POST['categuv'];
	$typeverre=$_POST['typeverre'];
    $top= $_POST['top'];
    $petitedescr=$_POST['petitedescr'];
	$lp= $_POST['lp'];
	$hv=0;
	$lv= $_POST['lv'];
	$lb= $_POST['lb'];
	$lm= 0;
	$type_menture=1;
    
   $image1 = $_FILES['img1']['name'];
   $target = "../assets/images/lunettes/".basename($image1);
   move_uploaded_file($_FILES['img1']['tmp_name'], $target);
   
   $image2 = $_FILES['img2']['name'];
   $target = "../assets/images/lunettes/".basename($image2);
   move_uploaded_file($_FILES['img2']['tmp_name'], $target); 

   $image3 = $_FILES['img3']['name'];
   $target = "../assets/images/lunettes/".basename($image3);
   move_uploaded_file($_FILES['img3']['tmp_name'], $target); 

   $image4 = $_FILES['img4']['name'];
   $target = "../assets/images/lunettes/".basename($image4);
   move_uploaded_file($_FILES['img4']['tmp_name'], $target); 

   $descr =htmlspecialchars($descr, ENT_QUOTES, 'UTF-8');
      
    
       $req3= $bdd->prepare("INSERT INTO `produit`(`id`, `nom`, `prix`, `id_marque`, `id_genre`, `idform`, `idcouleur`, `type_menture`, `promo`, `prix_reduc`, `id_materiaux`, `description`, `photo1`, `photo2`, `photo3`, `photo4`, `id_categoruv`, `adaptable_vue`, `id_type_verre`,`top`, `petite_desc`, `lp`, `hv`, `lv`, `lb`, `lm`)  
       VALUES (NULL,'$nom','$prix','$marque','$genre','$form','$couleur','$type_menture','$promotion','$prix_red','$materiau','$descr','$image1','$image2','$image3','$image4','$categuv','$adaptable','$typeverre','$top','$petitedescr','$lp','$hv','$lv','$lb','$lm')");
       
       $req3->execute();
      
      } 

if (isset($_POST['ok3'])) {
		$id=$_POST['id1'];
		$nom= $_POST['nom1'];
		$marque= $_POST['marque1'];
		$genre= $_POST['genre1'];
		$form= $_POST['form1'];
		$prix= $_POST['prix1'];
		$couleur= $_POST['couleur1'];
		$materiau= $_POST['materiau1'];
		$promotion= $_POST['promotion1'];
		$prix_red= $_POST['prix_red1'];
		$descr=$_POST['descr1'];
		$adaptable=$_POST['adaptable1'];
		$categuv=$_POST['categuv1'];
		$typeverre=$_POST['typeverre1'];
        $top= $_POST['top1'];
        $petitedescr=$_POST['petitedescr1'];
        $lp= $_POST['lp1'];
        $lv= $_POST['lv1'];
        $lb= $_POST['lb1'];
		$type_menture=1;
		
	   $image1 = $_FILES['img11']['name'];
	   $target = "../assets/images/lunettes/".basename($image1);
	   move_uploaded_file($_FILES['img11']['tmp_name'], $target);
	   
	   $image2 = $_FILES['img21']['name'];
	   $target = "../assets/images/lunettes/".basename($image2);
	   move_uploaded_file($_FILES['img21']['tmp_name'], $target); 
	
	   $image3 = $_FILES['img31']['name'];
	   $target = "../assets/images/lunettes/".basename($image3);
	   move_uploaded_file($_FILES['img31']['tmp_name'], $target); 
	
	   $image4 = $_FILES['img41']['name'];
	   $target = "../assets/images/lunettes/".basename($image4);
	   move_uploaded_file($_FILES['img41']['tmp_name'], $target); 
	

		  
		  
		
		   $req3= $bdd->prepare("UPDATE `produit` SET `nom`='$nom',`id_marque`='$marque',`id_genre`='$genre',`idform`='$form',`prix`='$prix',`idcouleur`='$couleur',`id_materiaux`='$materiau',`promo`='$promotion',`prix_reduc`='$prix_red',`description`='$descr',`type_menture`='$type_menture',`photo1`='$image1',`photo2`='$image2',`photo3`='$image3',`photo4`='$image4',`adaptable_vue`='$adaptable',`id_categoruv`='$categuv',`id_type_verre`='$typeverre',`top`='$top',`petite_desc`='$petitedescr',`lp`='$lp',`lv`='$lv',`lb`='$lb' WHERE `id`=".$id);		   
		   $req3->execute();
		  
		  } 

if (isset($_POST['ok2'])) {

	$id= $_POST['id2'];
     
   

      $req = $bdd->exec("DELETE FROM produit  WHERE `id`=".$id);
    } 

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="">
	<meta name="author" content="">
	<meta name="robots" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="format-detection" content="telephone=no">
	
	<!-- PAGE TITLE HERE -->
	<title>EcomProject Administration</title>
	
	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="images/favicon.png">
    <!-- Datatable -->
    <link href="vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
    <!-- Custom Stylesheet -->
	<link href="vendor/jquery-nice-select/css/nice-select.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>

<body data-typography="poppins" data-theme-version="dark" data-layout="vertical" data-nav-headerbg="color_1" data-headerbg="color_1" data-sidebar-style="full" data-sibebarbg="color_1" data-sidebar-position="fixed" data-header-position="fixed" data-container="wide" direction="ltr" data-primary="color_6">

    <!--*******************
        Preloader start
    ********************-->
   <div id="preloader">
		<div class="lds-ripple">
			<div></div>
			<div></div>
		</div>
    </div>
    <!--*******************
        Preloader end
    ********************-->


    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <a href="index.php" class="brand-logo">
				<div class="brand-title">
				    <img src="../assets/images/logo.png" alt="" class="logo" width="150">
				</div>
            </a>
            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->
		
		


		
		
        <!--**********************************
            Header start
        ***********************************-->
		<?php include_once 'header.php';  ?> 
                    
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
		<?php include_once 'sidebare.php';  ?> 
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">
				
				<div class="row page-titles">
					<ol class="breadcrumb">
						<li class="breadcrumb-item active"><a href="index.php" style="color:#fd7e14;">Accueil</a></li>
						<li class="breadcrumb-item"><a href="javascript:void(0)">Lunette de soleil</a></li>
					</ol>
                </div>
                <!-- row -->
                                
                <div class="row">
					<div class="col-12">
                        <div class="card">
                            <div class="card-header">
                            <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg2" style="font-size:16px;border-radius:1000px;">Ajouter Lunette de soleil</button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example3" class="display" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                <th>id</th>
                                                <th>Nom</th>
                                                <th>Prix</th>
                                                <th>Genre</th>
                                                <th>Marque</th>
                                                <th>Form</th>
                                                <th>Couleur</th>
                                                <th>Promo</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                                                            $req=$bdd->prepare("Select * from produit where type_menture=1");//0 veut dire vue,1 soleil
                                                                            $req->execute();
                                                                            
                                                                            while(($dns8= $req->fetch()) )
                                                                            {
                                    ?>
                                            <tr>
                                                <td><?php echo $dns8[0];?></td>
                                                <td><?php echo $dns8[1];?></td>
                                                <td><?php echo $dns8[3]." DA";?></td>
                                                <td><?php if($dns8[5]==1) echo "Homme"; elseif ($dns8[5]==2) echo "Femme"; else echo "Enfant";  ?></td>
                                                <td>
                                                <?php
                                                                            $req18=$bdd->prepare("Select * from marque where id=$dns8[4]");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                    ?>
                                                    <?php echo $dns81[1];?>
                                                </td>
                                                    <?php }?>

                                                    <td>
                                                <?php
                                                                            $req18=$bdd->prepare("Select * from form where id=$dns8[6]");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                    ?>
                                                    <?php echo $dns81[1];?>
                                                </td>
                                                    <?php }?>

                                                <td>
                                                <?php
                                                                            $req18=$bdd->prepare("Select * from couleur where id=$dns8[7]");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                    ?>
                                                    <?php echo $dns81[1];?>
                                                </td>
                                                    <?php }?>
                                                <td><?php if($dns8[15]==1) echo "Oui";  else echo "Non";?></td>
                                                <td>
													<div class="d-flex">
														<a href="#" onclick="remplirFormSuppr(<?php echo "'".$dns8['0']."'"; ?>)"  class="btn btn-primary shadow btn-xs sharp me-1" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg"><i class="fas fa-pencil-alt"></i></a>
														<a href="#" onclick="remplirFormSupp(<?php echo "'".$dns8['0']."'"; ?>)" class="btn btn-danger shadow btn-xs sharp" data-bs-toggle="modal" data-bs-target="#basicModal"><i class="fa fa-trash"></i></a>
													</div>												
												</td>												
                                            </tr>
                                            <?php }?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
				</div>
            </div>
        </div>


        <!--**********************************
            Content body end
        ***********************************-->

                                <div class="bootstrap-modal">
                                    <!-- Button trigger modal -->
                                    
                                    <!-- Modal -->
                                    <div class="modal fade" id="basicModal" style="display: none;" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                        <form method="post" action="lunette-soleil.php">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Supprimer</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <input type="text" type="hidden" name="id2" class="form-control" id="id2" >  
                                                <div class="modal-body" style="color:#fff;">Vous confirmez la supression de ce produit ?</div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Non</button>
                                                    <button type="submit" class="btn btn-primary" name="ok2">Oui</button>
                                                </div>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="bootstrap-modal">
                                    <!-- Large modal -->
                                    <div class="modal fade bd-example-modal-lg" tabindex="-1" style="display: none;" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
										<form method="post" action="lunette-soleil.php" enctype="multipart/form-data">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Modifier Lunette de soleil</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                            <div class="row">
																<input type="hidden" name="id1" id="id1"  class="form-control">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Réference <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="nom1" placeholder="Réference de la monture" class="form-control" required>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Marque <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="marque1" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisissez une marque</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from marque");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-4">
                                                                <label class="form-label">Genre <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="genre1" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisissez un genre</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from genre");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-5">
                                                                    <label class="form-label">Forme <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="form1" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisissez une forme</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from form");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-3">
                                                                    <label class="form-label">Prix <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="prix1" placeholder="Saisissez le prix" class="form-control" required>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                <label class="form-label">Couleur <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="couleur1" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisissez une couleur</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from couleur");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Materiau de la monture <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="materiau1" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisissez le materiau</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from type_materiaux");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-2">
                                                                <label class="form-label">Promotion <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="promotion1" id="inputState" style="display: none;">
                                                                        <option selected="">Choisir..</option>
                                                                        <option value="1"><?php echo "oui";?></option>
                                                                        <option value="0"><?php echo "non";?></option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-3">
                                                                    <label class="form-label">Prix de réduction (facultatif)</label>
                                                                    <input type="text" placeholder="Saisissez le prix" name="prix_red1" class="form-control">
                                                                </div>
																<div class="mb-3 col-md-2">
                                                                    <label class="form-label">Catégorie UV<span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="categuv1" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisir..</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from categorie_uv");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Adaptable à la vue <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="adaptable1" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisir..</option>
=                                                                        <option value="1"><?php echo "oui";?></option>
                                                                        <option value="0"><?php echo "non";?></option>
                                                                    </select>
                                                                </div>
																<div class="mb-3 col-md-4">
                                                                    <label class="form-label">Type verre<span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="typeverre1" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisir..</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from type_verre_soleil");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-3">
                                                                	<label class="form-label">Top <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="top1" id="inputState" style="display: none;">
                                                                        <option selected="">Choisir..</option>
                                                                        <option value="1"><?php echo "oui";?></option>
                                                                        <option value="0"><?php echo "non";?></option>
                                                                    </select>
                                                                </div>
																<div class="mb-3 col-md-4">
                                                                    <label class="form-label">Petite Description <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="petitedescr1" placeholder="Petite Description" class="form-control" required>
                                                                </div>
                                                            </div>
                                                            <div class="row">
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Largeur du pont <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="lp1" placeholder="Saisir" class="form-control" required>
                                                                </div>
																
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Largeur du verre <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="lv1" placeholder="Saisir" class="form-control" required>
                                                                </div>
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Longueur de la branche <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="lb1" placeholder="Saisir" class="form-control" required>
                                                                </div>
																
															</div>
                                                            <div class="row">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Description <span style="color:#fd7e14;">*</span></label>
                                                                    <textarea class="form-control" rows="4" name="descr1" id="comment" style="height: 137px;"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Photo 1 <span style="color:#fd7e14;">*</span></label>
                                                                    <div class="input-group">
                                                                        <div class="form-file">
                                                                            <input type="file" name="img11" class="form-file-input form-control" accept=".jpg, .png, .jpeg">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Photo 2 <span style="color:#fd7e14;">*</span></label>
                                                                    <div class="input-group">
                                                                        <div class="form-file">
                                                                            <input type="file" name="img21" class="form-file-input form-control" accept=".jpg, .png, .jpeg">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Photo 3 <span style="color:#fd7e14;">*</span></label>
                                                                    <div class="input-group">
                                                                        <div class="form-file">
                                                                            <input type="file" name="img31" class="form-file-input form-control" accept=".jpg, .png, .jpeg">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Photo 4 <span style="color:#fd7e14;">*</span></label>
                                                                    <div class="input-group">
                                                                        <div class="form-file">
                                                                            <input type="file" name="img41" class="form-file-input form-control" accept=".jpg, .png, .jpeg">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        
                                                     </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" name="ok3" class="btn btn-primary">Modifier</button>
                                                    </div>
                                            </div>
                                            </form>
                                        </div>
                                    </div>

                                </div>







                                <div class="bootstrap-modal">
                                    <!-- Large modal -->
                                    <div class="modal fade bd-example-modal-lg2" tabindex="-1" style="display: none;" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                        <form method="post" action="lunette-soleil.php" enctype="multipart/form-data">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Ajouter Lunette de soleil</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Réference <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="nom" placeholder="Réference de la monture" class="form-control" required>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Marque <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="marque" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisissez une marque</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from marque");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-4">
                                                                <label class="form-label">Genre <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="genre" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisissez un genre</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from genre");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-5">
                                                                    <label class="form-label">Forme <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="form" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisissez une forme</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from form");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-3">
                                                                    <label class="form-label">Prix <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="prix" placeholder="Saisissez le prix" class="form-control" required>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                <label class="form-label">Couleur <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="couleur" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisissez une couleur</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from couleur");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Materiau de la monture <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="materiau" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisissez le materiau</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from type_materiaux");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-2">
                                                                <label class="form-label">Promotion <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="promotion" id="inputState" style="display: none;">
                                                                        <option selected="">Choisir..</option>
                                                                        <option value="1"><?php echo "oui";?></option>
                                                                        <option value="0"><?php echo "non";?></option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-3">
                                                                    <label class="form-label">Prix de réduction (facultatif)</label>
                                                                    <input type="text" placeholder="Saisissez le prix" name="prix_red" class="form-control">
                                                                </div>
																<div class="mb-3 col-md-2">
                                                                    <label class="form-label">Catégorie UV <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="categuv" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisir..</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from categorie_uv");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Adaptable à la vue <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="adaptable" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisir..</option>
=                                                                        <option value="1"><?php echo "oui";?></option>
                                                                        <option value="0"><?php echo "non";?></option>
                                                                    </select>
                                                                </div>
																<div class="mb-3 col-md-5">
                                                                    <label class="form-label">Type verre<span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="typeverre" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choisir..</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from type_verre_soleil");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                                                            ?>
                                                                        <option value="<?php echo $dns81[0];?>"><?php echo $dns81[1];?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-3">
                                                                	<label class="form-label">Top <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="top" id="inputState" style="display: none;">
                                                                        <option selected="">Choisir..</option>
                                                                        <option value="1"><?php echo "oui";?></option>
                                                                        <option value="0"><?php echo "non";?></option>
                                                                    </select>
                                                                </div>
																<div class="mb-3 col-md-4">
                                                                    <label class="form-label">Petite Description <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="petitedescr" placeholder="Petite Description" class="form-control" required>
                                                                </div>
                                                            </div>
                                                            <div class="row">
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Largeur du pont <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="lp" placeholder="Saisir" class="form-control" required>
                                                                </div>
																
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Largeur du verre <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="lv" placeholder="Saisir" class="form-control" required>
                                                                </div>
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Longueur de la branche <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="lb" placeholder="Saisir" class="form-control" required>
                                                                </div>
																
															</div>
                                                            <div class="row">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Description <span style="color:#fd7e14;">*</span></label>
                                                                    <textarea class="form-control" rows="4" name="descr" id="comment" style="height: 137px;"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Photo 1 <span style="color:#fd7e14;">*</span></label>
                                                                    <div class="input-group">
                                                                        <div class="form-file">
                                                                            <input type="file" name="img1" class="form-file-input form-control" accept=".jpg, .png, .jpeg">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Photo 2 <span style="color:#fd7e14;">*</span></label>
                                                                    <div class="input-group">
                                                                        <div class="form-file">
                                                                            <input type="file" name="img2" class="form-file-input form-control" accept=".jpg, .png, .jpeg">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Photo 3 <span style="color:#fd7e14;">*</span></label>
                                                                    <div class="input-group">
                                                                        <div class="form-file">
                                                                            <input type="file" name="img3" class="form-file-input form-control" accept=".jpg, .png, .jpeg">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Photo 4 <span style="color:#fd7e14;">*</span></label>
                                                                    <div class="input-group">
                                                                        <div class="form-file">
                                                                            <input type="file" name="img4" class="form-file-input form-control" accept=".jpg, .png, .jpeg">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                
                                                            </div>
                                                        
                                                     </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" name="ok" class="btn btn-primary">Ajouter</button>
                                                    </div>
                                            </div>
                                            </form>
                                        </div>
                                    </div>

                                </div>
        <!--**********************************
            Footer start
        ***********************************-->
        <div class="footer">
            <div class="copyright">
                <p>Copyright © Designed &amp; Developed by <a href="../index.php" target="_blank">SAADA Samir</a> 2023</p>
            </div>
        </div>
        <!--**********************************
            Footer end
        ***********************************-->
<script>
    document.getElementById("id2").style.display = "none";  
</script>


<script>
		function remplirFormSuppr(id) {
  
			$("#id1").val(id);
  
}


      function remplirFormSupp(id) {

       $("#id2").val(id);      
     
}
</script>
        <!--**********************************
           Support ticket button start
        ***********************************-->

        <!--**********************************
           Support ticket button end
        ***********************************-->

        
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="vendor/global/global.min.js"></script>
    <script src="vendor/chart.js/Chart.bundle.min.js"></script>
	<!-- Apex Chart -->
	<script src="vendor/apexchart/apexchart.js"></script>
	
    <!-- Datatable -->
    <script src="vendor/datatables/js/jquery.dataTables.min.js"></script>
    <script src="js/plugins-init/datatables.init.js"></script>

	<script src="vendor/jquery-nice-select/js/jquery.nice-select.min.js"></script>

    <script src="js/custom.min.js"></script>
	<script src="js/dlabnav-init.js"></script>
	<script src="js/demo.js"></script>
   
</body>
</html>





					
