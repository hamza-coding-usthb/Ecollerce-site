<?php
function bdd()
{
try
{

$bdd = new PDO('mysql:host=localhost;dbname=ecomproejct', 'root', '');
$bdd->exec('SET NAMES utf8');
$bdd->exec('SET CHARACTER SET utf8');

}
catch (Exception $e)
{
die('Erreur : ' . $e->getMessage());
}
return $bdd;
}

?>
