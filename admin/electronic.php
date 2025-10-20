<?php

session_start();
include_once 'fonction.php';
$bdd=bdd();

if (isset($_POST['ok'])) {

    $nom= $_POST['nom'];
    $ref= $_POST['ref'];
    $marque= $_POST['marque'];
    $categoro= $_POST['genre'];
    $type= $_POST['type'];
    $prix= $_POST['prix'];
    $promotion= $_POST['promotion'];
    $prix_red= $_POST['prix_red'];
    $petitedescr=$_POST['petitedescr'];
    $descr=$_POST['descr'];
    $addinfo= $_POST['addinfo'];
    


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
$addinfo =htmlspecialchars($addinfo, ENT_QUOTES, 'UTF-8');
      
      
    
try {
    $req3 = $bdd->prepare("INSERT INTO `electronique`(`id`, `ref`, `nom`, `id_marque`, `id_categg`, `prix`, `photo1`, `photo2`, `photo3`, `photo4`, `promo`, `prix_reduc`, `description`, `petite_desc`, `id_typeeee`, `add_info`) 
    VALUES (NULL,'$ref','$nom','$marque','$categoro','$prix','$image1','$image2','$image3','$image4','$promotion','$prix_red','$descr','$petitedescr','$type','$addinfo')");
    
    $req3->execute();


} catch (PDOException $e) {
    // If an exception occurs during execution, print an error message.
    echo "Error: " . $e->getMessage();
}

      
      } 

      if (isset($_POST['ok3'])) {
        $nom = $_POST['nom1'];
        $ref = $_POST['ref1'];
        $marque = $_POST['marque1'];
        $categoro = $_POST['genre1'];
        $type = $_POST['type1'];
        $prix = $_POST['prix1'];
        $promotion = $_POST['promotion1'];
        $prix_red = $_POST['prix_red1'];
        $petitedescr = $_POST['petitedescr1'];
        $descr = $_POST['descr1'];
        $addinfo = $_POST['addinfo1'];
    
        // File uploads
        $image1 = $_FILES['img11']['name'];
        $target1 = "../assets/images/lunettes/".basename($image1);
        move_uploaded_file($_FILES['img11']['tmp_name'], $target1);
    
        $image2 = $_FILES['img21']['name'];
        $target2 = "../assets/images/lunettes/".basename($image2);
        move_uploaded_file($_FILES['img21']['tmp_name'], $target2);
    
        $image3 = $_FILES['img31']['name'];
        $target3 = "../assets/images/lunettes/".basename($image3);
        move_uploaded_file($_FILES['img31']['tmp_name'], $target3);
    
        $image4 = $_FILES['img41']['name'];
        $target4 = "../assets/images/lunettes/".basename($image4);
        move_uploaded_file($_FILES['img41']['tmp_name'], $target4);
    
        // Prepare SQL statement
        $req3 = $bdd->prepare("INSERT INTO `electronique`(`id`, `ref`, `nom`, `id_marque`, `id_categg`, `prix`, `photo1`, `photo2`, `photo3`, `photo4`, `promo`, `prix_reduc`, `description`, `petite_desc`, `id_typeeee`, `add_info`) 
        VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        // Bind parameters
        $req3->bindParam(1, $ref);
        $req3->bindParam(2, $nom);
        $req3->bindParam(3, $marque);
        $req3->bindParam(4, $categoro);
        $req3->bindParam(5, $prix);
        $req3->bindParam(6, $image1);
        $req3->bindParam(7, $image2);
        $req3->bindParam(8, $image3);
        $req3->bindParam(9, $image4);
        $req3->bindParam(10, $promotion);
        $req3->bindParam(11, $prix_red);
        $req3->bindParam(12, $descr);
        $req3->bindParam(13, $petitedescr);
        $req3->bindParam(14, $type);
        $req3->bindParam(15, $addinfo);
    
        // Execute the query
        $req3->execute();
    }
    

if (isset($_POST['ok2'])) {

	$id= $_POST['id2'];
     
   

      $req = $bdd->exec("DELETE FROM electronique  WHERE `id`=".$id);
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
	<meta name="description" content="Fillow : Fillow Saas Admin  Bootstrap 5 Template">
	<meta property="og:title" content="Fillow : Fillow Saas Admin  Bootstrap 5 Template">
	<meta property="og:description" content="Fillow : Fillow Saas Admin  Bootstrap 5 Template">
	<meta property="og:image" content="https://fillow.dexignlab.com/xhtml/social-image.png">
	<meta name="format-detection" content="telephone=no">
	
	<!-- PAGE TITLE HERE -->
	<title>SNAPAOO Administration</title>
	
	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="images/favicon.png">
    <!-- Datatable -->
    <link href="vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
    <!-- Custom Stylesheet -->
	<link href="vendor/jquery-nice-select/css/nice-select.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

	<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

</head>

<body data-typography="poppins" data-theme-version="dark" data-layout="vertical" data-nav-headerbg="color_1" data-headerbg="color_1" data-sidebar-style="full" data-sibebarbg="color_1" data-sidebar-position="fixed" data-header-position="fixed" data-container="wide" direction="ltr" data-primary="color_6">

    


    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div >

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
						<li class="breadcrumb-item active"><a href="index.php" style="color:#fd7e14;">Home</a></li>
						<li class="breadcrumb-item"><a href="javascript:void(0)">Products</a></li>
					</ol>
                </div>
                <!-- row -->
                                
                <div class="row">
					<div class="col-12">
                        <div class="card">
                            <div class="card-header">
                            <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg2" style="font-size:16px;border-radius:1000px;">Add Product</button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example3" class="display" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                <th>id</th>
                                                <th>Name</th>
                                                <th>Price</th>
                                                <th>Brand</th>
                                                <th>Category</th>
                                                <th>Promo</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                                                            $req=$bdd->prepare("Select * from electronique ");
                                                                            $req->execute();
                                                                            
                                                                            while(($dns8= $req->fetch()) )
                                                                            {
                                    ?>
                                            <tr>
                                                <td><?php echo $dns8[0];?></td>
                                                <td><?php echo $dns8[2];?></td>
                                                <td><?php echo $dns8[5]." DA";?></td>
                                                <td>
                                                <?php
                                                                            $req18=$bdd->prepare("Select * from marque_electro where id=$dns8[3]");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                    ?>
                                                    <?php echo $dns81[1];?>
                                                </td>
                                                    <?php }?>

                                                    <td>
                                                <?php
                                                                            $req18=$bdd->prepare("Select * from categori_electro where id=$dns8[4]");//0 veut dire vue,1 soleil
                                                                            $req18->execute();
                                                                            
                                                                            while(($dns81= $req18->fetch()) )
                                                                            {
                                    ?>
                                                    <?php echo $dns81[1];?>
                                                </td>
                                                 

                                                
                                                    <?php }?>
                                                <td><?php if($dns8[10]==1) echo "Yes";  else echo "No";?></td>
												
                                                <td>
													<div class="d-flex">
                                                    
                                                    <a href="#" onclick="remplirFormSuppr('<?php echo $dns8[0]; ?>')" class="btn btn-primary shadow btn-xs sharp me-1" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg"><i class="fas fa-pencil-alt"></i></a>
														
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
                                        <form method="post" action="electronic.php">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Delete</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <input type="text" type="hidden" name="id2" class="form-control" id="id2" >  
                                                <div class="modal-body" style="color:#fff;">Do you confirm the deletion ?</div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">No</button>
                                                    <button type="submit" class="btn btn-primary" name="ok2">Yes</button>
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
										<form method="post" action="electronic.php" enctype="multipart/form-data">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Product</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                            <div class="row">
																<input type="hidden" name="id1" id="id1"  class="form-control">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Name <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="nom1" id="nom1" placeholder="Name of the Product" class="form-control" required>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Ref <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="ref1" id="ref1" placeholder="Ref" class="form-control" required>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Brand <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="marque1" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choose</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from marque_electro");//0 veut dire vue,1 soleil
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
                                                                    <label class="form-label">Category <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="genre1" id="inputState" style="display: none;" required>
                                                                    <option selected="">Choose</option>
                                                                        <?php
                                                                        $req18 = $bdd->prepare("SELECT * FROM categori_electro");
                                                                        $req18->execute();
                                                                        
                                                                        while ($dns81 = $req18->fetch()) {
                                                                            
                                                                            ?>
                                                                            <option value="<?php echo $dns81[0]; ?>" ><?php echo $dns81[1]; ?></option>
                                                                            <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-5">
                                                                    <label class="form-label">Type <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="type1" id="inputState" style="display: none;" required>
                                                                        <option selected="">Select </option>
                                                                        <option value="electro">Electronics</option>
                                                                        <option value="fourniture">Fourniture</option>
                                                                        <option value="cloth">Clothes</option>
                                                                        <option value="shoes">Shoes</option>
                                                                        <option value="tv">Tv</option>
                                                                        <option value="bag">Bag</option>
                                                                        <option value="gift">Gift</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-3">
                                                                    <label class="form-label">Price <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="prix1" id="prix1" placeholder="Saisissez le prix" class="form-control" required>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="row">
                                                                <div class="mb-3 col-md-4">
                                                                <label class="form-label">Promotion <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="promotion1" id="inputState" style="display: none;">
                                                                        <option selected="">Select..</option>
                                                                        <option value="1"><?php echo "oui";?></option>
                                                                        <option value="0"><?php echo "non";?></option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-3">
                                                                    <label class="form-label">Discount Price (optional)</label>
                                                                    <input type="text" placeholder="Saisissez le prix" name="prix_red1" class="form-control">
                                                                </div>
																
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Short Description <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="petitedescr1" id="petitedescr1" placeholder="Short Description" class="form-control" required>
                                                                </div>
                                                            </div>
															
                                                            <div class="row">
                                                                <div class="mb-3">
                                                                    <label class="form-label"> Description <span style="color:#fd7e14;">*</span></label>
                                                                    <textarea class="form-control " rows="20" name="descr1"  style="height: 101px;"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Additional info <span style="color:#fd7e14;">*</span></label>
                                                                    <textarea class="form-control" rows="4" name="addinfo1" id="musummernote1" style="height: 401px;"></textarea>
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
                                                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" name="ok3" class="btn btn-primary">Edit</button>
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
                                        <form method="post" action="electronic.php" enctype="multipart/form-data">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Add Product</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                            <div class="row">
                                                            <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Name <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="nom" id="nom" placeholder="Name of the Product" class="form-control" required>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Ref <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="ref" id="ref" placeholder="Ref" class="form-control" required>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Brand <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="marque" id="inputState" style="display: none;" required>
                                                                        <option selected="">Choose</option>
                                                                        <?php
                                                                            $req18=$bdd->prepare("Select * from marque_electro");//0 veut dire vue,1 soleil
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
                                                                    <label class="form-label">Category <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="genre" id="inputState" style="display: none;" required>
                                                                    <option selected="">Choose</option>
                                                                        <?php
                                                                        $req18 = $bdd->prepare("SELECT * FROM categori_electro");
                                                                        $req18->execute();
                                                                        
                                                                        while ($dns81 = $req18->fetch()) {
                                                                            
                                                                            ?>
                                                                            <option value="<?php echo $dns81[0]; ?>" ><?php echo $dns81[1]; ?></option>
                                                                            <?php
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-5">
                                                                    <label class="form-label">Type <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="type" id="inputState" style="display: none;" required>
                                                                        <option selected="">Select </option>
                                                                        <option value="electro">Electronics</option>
                                                                        <option value="fourniture">Fourniture</option>
                                                                        <option value="cloth">Clothes</option>
                                                                        <option value="shoes">Shoes</option>
                                                                        <option value="tv">Tv</option>
                                                                        <option value="bag">Bag</option>
                                                                        <option value="gift">Gift</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-3">
                                                                    <label class="form-label">Price <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="prix" id="prix" placeholder="Saisissez le prix" class="form-control" required>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="row">
                                                                <div class="mb-3 col-md-4">
                                                                <label class="form-label">Promotion <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="promotion" id="inputState" style="display: none;">
                                                                        <option selected="">Select..</option>
                                                                        <option value="1"><?php echo "oui";?></option>
                                                                        <option value="0"><?php echo "non";?></option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3 col-md-3">
                                                                    <label class="form-label">Discount Price (optional)</label>
                                                                    <input type="text" placeholder="Saisissez le prix" name="prix_red" class="form-control">
                                                                </div>
																
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Short Description <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="petitedescr" id="petitedescr" placeholder="Short Description" class="form-control" required>
                                                                </div>
                                                            </div>
															
                                                            <div class="row">
                                                                <div class="mb-3">
                                                                    <label class="form-label"> Description <span style="color:#fd7e14;">*</span></label>
                                                                    <textarea class="form-control " rows="20" name="descr" style="height: 101px;" ></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Additional info <span style="color:#fd7e14;">*</span></label>
                                                                    <textarea class="form-control" rows="4" name="addinfo" id="musummernote" style="height: 401px;"></textarea>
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
                                                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" name="ok" class="btn btn-primary">Add Product</button>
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
   
		function remplirFormSuppr(id,a,b,c,d,e,f) {
  
			$("#id1").val(id);
            $("#nom1").val(a);
            $("#prix1").val(b);
            $("#petitedescr1").val(c);
            $("#lp1").val(d);
            $("#lv1").val(e);
            $("#lb1").val(f);
            
            
        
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

      
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<script>
    $(document).ready(function() {
		$('#musummernote').summernote({
                height: 200 
            });
        $('.dropdown-toggle').dropdown();
    });
</script>

<script>
    $(document).ready(function() {
		$('#musummernote1').summernote({
                height: 200 
            });
        $('.dropdown-toggle').dropdown();
    });
</script>
  

    <!-- Required vendors -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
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

	<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

   
</body>
</html>





					
