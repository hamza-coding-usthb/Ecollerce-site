<?php

session_start();
include_once 'fonction.php';
$bdd=bdd();
?>
<div class="card mt-3">
                            <div class="card-header"> Invoice <strong>01/01/01/2018</strong> <span class="float-end">
                                    <strong>Status:</strong> Pending</span> </div>
                            <div class="card-body">
                                <div class="row mb-5">
                                    <div class="mt-4 col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                        <h6>From:</h6>

                                                                            <?php
                                                                            $req2=$bdd->prepare("Select * from commander where id=".$_POST['idcommande']);//0 veut dire vue,1 soleil
                                                                            $req2->execute();
                                                                            
                                                                            $dns7= $req2->fetch()
                                                                            
                                    ?>
                                        <div> <strong><?php echo $dns7[1]." ".$dns7[2];?></strong> </div>
                                        <div>Email : <?php echo $dns7[10]?></div>
                                        <div>Adresse : <?php echo $dns7[6]?></div>
                                        <div>Téléphone : <?php echo $dns7[3]?></div>
                                        <div>Wilaya : <?php echo $dns7[4]?></div>
                                        <div>Code Postal : <?php echo $dns7[5]?></div>
                                        <div>La commande se fait : <?php if($dns7[8]==0)echo "en magasin"; else echo " par livraison";?></div>
                                    </div>
                                    <div class="mt-4 col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                        <h6>To:</h6>
                                        <div> <strong>EcomProject</strong> </div>
                                        <div>Date de la commande : <?php echo $dns7[9]?></div>

                                    </div>
                                    <div class="mt-4 col-xl-6 col-lg-6 col-md-12 col-sm-12 d-flex justify-content-lg-end justify-content-md-center justify-content-xs-start">
                                        <div class="row align-items-center">
                                            <?php if (isset($dns7[7])){?></td>
                                                <span > Ordonance : </span><br>
                                            <div class="row mt-4 sp4" id="lightgallery">
												<a href="../assets/images/lunettes/<?php echo $dns7[7]?>" data-exthumbimage="../assets/images/lunettes/<?php echo $dns7[7]?>" data-src="../assets/images/lunettes/<?php echo $dns7[7]?>" class="mb-1 col-lg-4 col-xl-4 col-sm-4 col-6">
													<img src="../assets/images/lunettes/<?php echo $dns7[7]?>" alt="" class="img-fluid">
												</a>
											</div>
                                                <?php }else{ ?>
                                                    <span > Ordonance : Aucune ordonnace dans la commande</span><br>
                                                <?php } ?>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th class="center">#</th>
                                                <th>Produit</th>
                                                <th>Description</th>
                                                <th class="right">Prix Produit</th>
                                                <th class="center">Quantité</th>
                                                <th class="right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php                               $id=intval($_POST['idcommande']);
                                                                            $req2=$bdd->prepare("Select * from liste where idc= $id");//0 veut dire vue,1 soleil
                                                                            $req2->execute();
                                                                            $i=1;
                                                                            while($dns8= $req2->fetch()){
                                                                            
                                    ?>
                                            <tr>
                                                <td class="center"><?php echo $i; ?></td>
                                                <td class="left strong"><?php echo $dns8[2]?></td>
                                                <td class="left"><?php echo $dns7[11];?>
                                                <td class="right"><?php echo $dns8[3]." DA";?></td>
                                                <td class="center"><?php echo $dns8[4];?></td>
                                                <td class="right"><?php echo $dns8[4]*$dns8[3]." DA";?></td>
                                            </tr>
                                          <?php $i++;} ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php                               $id=intval($_POST['idcommande']);
                                                                            $req2=$bdd->prepare("Select * from liste where idc= $id");//0 veut dire vue,1 soleil
                                                                            $req2->execute();
                                                                            $soustotal=0;
                                                                            while($dns8= $req2->fetch()){
                                                                                $soustotal=$soustotal+$dns8[4]*$dns8[3];
                                                                            }
                                                                            
                                    ?>
                                <div class="row">
                                    <div class="col-lg-4 col-sm-5"> </div>
                                    <div class="col-lg-4 col-sm-5 ms-auto">
                                        <table class="table table-clear">
                                            <tbody>
                                                <tr>
                                                    <td class="left"><strong>Sous Total</strong></td>
                                                    <td class="right"><?php echo $soustotal." DA";?></td>
                                                </tr>
                                                <tr>
                                                    <td class="left"><strong>Tarif Livraison</strong></td>
                                                    <td class="right"><?php echo $dns7[13];?></td>
                                                </tr>
                                                <tr>
                                                    <td class="left"><strong>Tarif Correction verre</strong></td>
                                                    <td class="right"><?php echo $dns7[14];?></td>
                                                </tr>
                                                <tr>
                                                    <td class="left"><strong>Total</strong></td>
                                                    <td class="right"><strong><?php 
                                                        $total=$soustotal+$dns7[14]+$dns7[13];
                                                        echo $total." DA";
                                                    ?>
                                                    </strong></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>