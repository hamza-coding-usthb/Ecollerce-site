<?php

session_start();
include_once 'fonction.php';
$bdd=bdd();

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
	$top= $_POST['top'];
    $petitedescr=$_POST['petitedescr'];
	$lp= $_POST['lp'];
	$hv= 0;
	$lv= $_POST['lv'];
	$lb= $_POST['lb'];
	$lm= 0;
    $type_menture=0;
    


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

      
      
    
try {
    $req3 = $bdd->prepare("INSERT INTO `produit`(`id`, `nom`, `prix`, `id_marque`, `id_genre`, `idform`, `idcouleur`, `type_menture`, `promo`, `prix_reduc`, `id_materiaux`, `description`, `photo1`, `photo2`, `photo3`, `photo4`, `top`, `petite_desc`, `lp`, `hv`, `lv`, `lb`, `lm`,`id_categoruv`,`adaptable_vue`)  
        VALUES (NULL,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    
    $req3->execute([$nom, $prix, $marque, $genre, $form, $couleur, $type_menture, $promotion, $prix_red, $materiau, $descr, $image1, $image2, $image3, $image4, $top, $petitedescr, $lp, $hv, $lv, $lb, $lm,0,1]);


} catch (PDOException $e) {
    // If an exception occurs during execution, print an error message.
    echo "Error: " . $e->getMessage();
}

      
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
		$top= $_POST['top1'];
		$petitedescr=$_POST['petitedescr1'];
		$lp= $_POST['lp1'];
		$hv= $_POST['hv1'];
		$lv= $_POST['lv1'];
		$lb= $_POST['lb1'];
		$lm= $_POST['lm1'];
		$ref=$_POST['ref1'];
		$type_menture=0;
		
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
	

		  
		  
		
		   $req3= $bdd->prepare("UPDATE `produit` SET `nom`='$nom',`id_marque`='$marque',`id_genre`='$genre',`idform`='$form',`prix`='$prix',`idcouleur`='$couleur',`id_materiaux`='$materiau',`promo`='$promotion',`prix_reduc`='$prix_red',`description`='$descr',`type_menture`='$type_menture',`photo1`='$image1',`photo2`='$image2',`photo3`='$image3',`photo4`='$image4',`top`='$top',`petite_desc`='$petitedescr',`lp`='$lp',`hv`='$hv',`lv`='$lv',`lb`='$lb',`lm`='$lm' WHERE `id`=".$id);		   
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
            Chat box start
        ***********************************-->
		<div class="chatbox">
			<div class="chatbox-close"></div>
			<div class="custom-tab-1">
				<ul class="nav nav-tabs">
					<li class="nav-item">
						<a class="nav-link" data-bs-toggle="tab" href="#notes">Notes</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-bs-toggle="tab" href="#alerts">Alerts</a>
					</li>
					<li class="nav-item">
						<a class="nav-link active" data-bs-toggle="tab" href="#chat">Chat</a>
					</li>
				</ul>
				<div class="tab-content">
					<div class="tab-pane fade active show" id="chat" role="tabpanel">
						<div class="card mb-sm-3 mb-md-0 contacts_card dlab-chat-user-box">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect fill="#000000" x="4" y="11" width="16" height="2" rx="1"></rect><rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-270.000000) translate(-12.000000, -12.000000) " x="4" y="11" width="16" height="2" rx="1"></rect></g></svg></a>
								<div>
									<h6 class="mb-1">Chat List</h6>
									<p class="mb-0">Show All</p>
								</div>
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg></a>
							</div>
							<div class="card-body contacts_body p-0 dlab-scroll  " id="DLAB_W_Contacts_Body">
								<ul class="contacts">
									<li class="name-first-letter">A</li>
									<li class="active dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/1.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Archie Parker</span>
												<p>Kalid is online</p>
											</div>
										</div>
									</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/2.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Alfie Mason</span>
												<p>Taherah left 7 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/3.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>AharlieKane</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/4.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Athan Jacoby</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">B</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/5.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Bashid Samim</span>
												<p>Rashid left 50 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/1.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Breddie Ronan</span>
												<p>Kalid is online</p>
											</div>
										</div>
									</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/2.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Ceorge Carson</span>
												<p>Taherah left 7 mins ago</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">D</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/3.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Darry Parker</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/4.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Denry Hunter</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">J</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/5.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Jack Ronan</span>
												<p>Rashid left 50 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/1.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Jacob Tucker</span>
												<p>Kalid is online</p>
											</div>
										</div>
									</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/2.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>James Logan</span>
												<p>Taherah left 7 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/3.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Joshua Weston</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">O</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/4.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Oliver Acker</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dlab-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/5.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Oscar Weston</span>
												<p>Rashid left 50 mins ago</p>
											</div>
										</div>
									</li>
								</ul>
							</div>
						</div>
						<div class="card chat dlab-chat-history-box d-none">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);" class="dlab-chat-history-back">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><polygon points="0 0 24 0 24 24 0 24"></polygon><rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000) " x="14" y="7" width="2" height="10" rx="1"></rect><path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997) "></path></g></svg>
								</a>
								<div>
									<h6 class="mb-1">Chat with Khelesh</h6>
									<p class="mb-0 text-success">Online</p>
								</div>							
								<div class="dropdown">
									<a href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg></a>
									<ul class="dropdown-menu dropdown-menu-end">
										<li class="dropdown-item"><i class="fa fa-user-circle text-primary me-2"></i> View profile</li>
										<li class="dropdown-item"><i class="fa fa-users text-primary me-2"></i> Add to btn-close friends</li>
										<li class="dropdown-item"><i class="fa fa-plus text-primary me-2"></i> Add to group</li>
										<li class="dropdown-item"><i class="fa fa-ban text-primary me-2"></i> Block</li>
									</ul>
								</div>
							</div>
							<div class="card-body msg_card_body dlab-scroll" id="DLAB_W_Contacts_Body3">
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Hi, how are you samim?
										<span class="msg_time">8:40 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Hi Khalid i am good tnx how about you?
										<span class="msg_time_send">8:55 AM, Today</span>
									</div>
									<div class="img_cont_msg">
								<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am good too, thank you for your chat template
										<span class="msg_time">9:00 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										You are welcome
										<span class="msg_time_send">9:05 AM, Today</span>
									</div>
									<div class="img_cont_msg">
								<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am looking for your next templates
										<span class="msg_time">9:07 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Ok, thank you have a good day
										<span class="msg_time_send">9:10 AM, Today</span>
									</div>
									<div class="img_cont_msg">
										<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Bye, see you
										<span class="msg_time">9:12 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Hi, how are you samim?
										<span class="msg_time">8:40 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Hi Khalid i am good tnx how about you?
										<span class="msg_time_send">8:55 AM, Today</span>
									</div>
									<div class="img_cont_msg">
								<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am good too, thank you for your chat template
										<span class="msg_time">9:00 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										You are welcome
										<span class="msg_time_send">9:05 AM, Today</span>
									</div>
									<div class="img_cont_msg">
								<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am looking for your next templates
										<span class="msg_time">9:07 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Ok, thank you have a good day
										<span class="msg_time_send">9:10 AM, Today</span>
									</div>
									<div class="img_cont_msg">
										<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Bye, see you
										<span class="msg_time">9:12 AM, Today</span>
									</div>
								</div>
							</div>
							<div class="card-footer type_msg">
								<div class="input-group">
									<textarea class="form-control" placeholder="Type your message..."></textarea>
									<div class="input-group-append">
										<button type="button" class="btn btn-primary"><i class="fa fa-location-arrow"></i></button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="tab-pane fade" id="alerts" role="tabpanel">
						<div class="card mb-sm-3 mb-md-0 contacts_card">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg></a>
								<div>
									<h6 class="mb-1">Notications</h6>
									<p class="mb-0">Show All</p>
								</div>
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path><path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path></g></svg></a>
							</div>
							<div class="card-body contacts_body p-0 dlab-scroll" id="DLAB_W_Contacts_Body1">
								<ul class="contacts">
									<li class="name-first-letter">SEVER STATUS</li>
									<li class="active">
										<div class="d-flex bd-highlight">
											<div class="img_cont primary">KK</div>
											<div class="user_info">
												<span>David Nester Birthday</span>
												<p class="text-primary">Today</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">SOCIAL</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="img_cont success">RU</div>
											<div class="user_info">
												<span>Perfection Simplified</span>
												<p>Jame Smith commented on your status</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">SEVER STATUS</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="img_cont primary">AU</div>
											<div class="user_info">
												<span>AharlieKane</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="img_cont info">MO</div>
											<div class="user_info">
												<span>Athan Jacoby</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
								</ul>
							</div>
							<div class="card-footer"></div>
						</div>
					</div>
					<div class="tab-pane fade" id="notes">
						<div class="card mb-sm-3 mb-md-0 note_card">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect fill="#000000" x="4" y="11" width="16" height="2" rx="1"></rect><rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-270.000000) translate(-12.000000, -12.000000) " x="4" y="11" width="16" height="2" rx="1"></rect></g></svg></a>
								<div>
									<h6 class="mb-1">Notes</h6>
									<p class="mb-0">Add New Nots</p>
								</div>
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path><path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path></g></svg></a>
							</div>
							<div class="card-body contacts_body p-0 dlab-scroll" id="DLAB_W_Contacts_Body2">
								<ul class="contacts">
									<li class="active">
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>New order placed..</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>Youtube, a video-sharing website..</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>john just buy your product..</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>Athan Jacoby</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--**********************************
            Chat box End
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
						<li class="breadcrumb-item"><a href="javascript:void(0)">Lunette de vue</a></li>
					</ol>
                </div>
                <!-- row -->
                                
                <div class="row">
					<div class="col-12">
                        <div class="card">
                            <div class="card-header">
                            <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg2" style="font-size:16px;border-radius:1000px;">Ajouter Lunette de vue</button>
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
                                                                            $req=$bdd->prepare("Select * from produit where type_menture=0");//0 veut dire vue,1 soleil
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
                                                    
                                                    <a href="#" onclick="remplirFormSuppr(
                                                        '<?php echo $dns8[0]; ?>',
                                                        '<?php echo $dns8[2]; ?>',
                                                        '<?php echo $dns8[3]; ?>',
                                                        '<?php echo $dns8[23]; ?>',
                                                        '<?php echo $dns8[24]; ?>',
                                                        '<?php echo $dns8[26]; ?>',
                                                        '<?php echo $dns8[27]; ?>'
                                                    )" class="btn btn-primary shadow btn-xs sharp me-1" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg"><i class="fas fa-pencil-alt"></i></a>
														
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
                                        <form method="post" action="lunette-vue.php">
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
										<form method="post" action="lunette-vue.php" enctype="multipart/form-data">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Modifier Lunette de vue</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                            <div class="row">
																<input type="hidden" name="id1" id="id1"  class="form-control">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Référence <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="nom1" id="nom1" placeholder="Réference de la monture" class="form-control" required>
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
                                                                        $req18 = $bdd->prepare("SELECT * FROM genre");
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
                                                                    <input type="text" name="prix1" id="prix1" placeholder="Saisissez le prix" class="form-control" required>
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
                                                                <div class="mb-3 col-md-4">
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
                                                                	<label class="form-label">Top <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="top1" id="inputState" style="display: none;">
                                                                        <option selected="">Choisir..</option>
                                                                        <option value="1"><?php echo "oui";?></option>
                                                                        <option value="0"><?php echo "non";?></option>
                                                                    </select>
                                                                </div>
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Petite Description <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="petitedescr1" id="petitedescr1" placeholder="Petite Description" class="form-control" required>
                                                                </div>
                                                            </div>
															<div class="row">
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Largeur du pont <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="lp1" id="lp1" placeholder="Saisir" class="form-control" required>
                                                                </div>
																
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Largeur du verre <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="lv1" id="lv1" placeholder="Saisir" class="form-control" required>
                                                                </div>
																<div class="mb-3 col-md-3">
                                                                    <label class="form-label">Longueur de la branche <span style="color:#fd7e14;">*</span></label>
                                                                    <input type="text" name="lb1" id="lb1" placeholder="Saisir" class="form-control" required>
                                                                </div>
																
															</div>
                                                            <div class="row">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Description <span style="color:#fd7e14;">*</span></label>
                                                                    <textarea class="form-control" rows="4" name="descr1" id="descr1" style="height: 137px;"></textarea>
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
                                        <form method="post" action="lunette-vue.php" enctype="multipart/form-data">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Ajouter Lunette de vue</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label">Référence <span style="color:#fd7e14;">*</span></label>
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
                                                                <select class="form-control default-select wide" name="genre" id="inputState" style="display: none;" required data-default-value="">
                                                                <option selected="">Choisissez un genre</option>
                                                                   <?php
                                                                    $req18 = $bdd->prepare("SELECT * FROM genre");
                                                                    $req18->execute();
                                                                    
                                                                    while ($dns81 = $req18->fetch()) {
                                                                        ?>
                                                                        <option value="<?php echo $dns81[0]; ?>"><?php echo $dns81[1]; ?></option>
                                                                        <?php
                                                                    }
                                                                    ?>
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
                                                                <div class="mb-3 col-md-4">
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
                                                                	<label class="form-label">Top <span style="color:#fd7e14;">*</span></label>
                                                                    <select class="form-control default-select wide" name="top" id="inputState" style="display: none;">
                                                                        <option selected="">Choisir..</option>
                                                                        <option value="1"><?php echo "oui";?></option>
                                                                        <option value="0"><?php echo "non";?></option>
                                                                    </select>
                                                                </div>
																<div class="mb-3 col-md-3">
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





					
