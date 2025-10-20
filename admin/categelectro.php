<?php

session_start();
include_once 'fonction.php';
$bdd=bdd();

if (isset($_POST['ok'])) {

        $nom= $_POST['nom'];
        $type= $_POST['marque'];
       $req3= $bdd->prepare("INSERT INTO `categori_electro`(`id`, `nom`, `type`)  VALUES (NULL,'$nom','$type')");
       
       $req3->execute();
      
} 

if (isset($_POST['ok3'])) {
    
    $id=$_POST['id3'];
    $nom= $_POST['nom1'];
    $type= $_POST['marque1'];
		  
		
		   $req3= $bdd->prepare("UPDATE `categori_electro` SET `nom`='$nom',`type`='$type'  WHERE `id`=".$id);		   
		   $req3->execute();
		  
		  } 

if (isset($_POST['ok2'])) {

	  $id= $_POST['id2'];
      $req = $bdd->exec("DELETE FROM categori_electro  WHERE `id`=".$id);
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
						<li class="breadcrumb-item active"><a href="index.php" style="color:#fd7e14;">Home</a></li>
						<li class="breadcrumb-item"><a href="javascript:void(0)">Category</a></li>
					</ol>
                </div>
                <!-- row -->
                                
                <div class="row">
					<div class="col-12">
                        <div class="card">
                            <div class="card-header">
                            <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#basicModal1" style="font-size:16px;border-radius:1000px;">Add Category</button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example3" class="display" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                <th>id</th>
                                                <th>Name</th>
                                                <th>Type</th>

                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                                                            $req=$bdd->prepare("Select * from categori_electro");//0 veut dire vue,1 soleil
                                                                            $req->execute();
                                                                            
                                                                            while(($dns8= $req->fetch()) )
                                                                            {
                                    ?>
                                            <tr>
                                                <td><?php echo $dns8[0];?></td>
                                                <td><?php echo $dns8[1];?></td>
                                                <td><?php echo $dns8[2];?></td>
                                                <td>
													<div class="d-flex">
														<a href="#" onclick="remplirFormSuppr(<?php echo "'".$dns8['0']."'"; ?>)"  class="btn btn-primary shadow btn-xs sharp me-1" data-bs-toggle="modal" data-bs-target="#basicModal2"><i class="fas fa-pencil-alt"></i></a>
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
                                        <form method="post" action="categelectro.php">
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
                                    <!-- Modal -->
                                    <div class="modal fade" id="basicModal2">
                                        <div class="modal-dialog" role="document">
                                        <form method="post" action="categelectro.php" enctype="multipart/form-data">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Category</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                    <input type="hidden" name="id3" class="form-control" id="id3" >  
                                                                    <label class="form-label">Name <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="nom1" placeholder="Category Name" class="form-control" required>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Type <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="marque1" id="inputState" style="display: none;" required>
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
                                    <!-- Modal -->
                                    <div class="modal fade" id="basicModal1">
                                        <div class="modal-dialog" role="document">
                                        <form method="post" action="categelectro.php" enctype="multipart/form-data">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Add Category</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Name <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="nom" placeholder="Category Name" class="form-control" required>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Type <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="marque" id="inputState" style="display: none;" required>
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
                            
                                                            </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" name="ok" class="btn btn-primary">Add</button>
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
                <p>Copyright © Designed &amp; Developed by <a href="../index.php" target="_blank">SAADA Samir & TAOURIRT Hamza</a> 2023</p>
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
  
			$("#id3").val(id);
  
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





					
