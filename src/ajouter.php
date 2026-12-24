<?php

require_once 'db.php';

$intitule = $_POST['intitule'];
$descri_ption = $_POST['descri_ption'];
$categorie_id = $_POST['categorie_id'];
$formateur_id = $_POST['formateur_id'];
$niveau = $_POST['niveau'];
$duree = $_POST['duree'];
$prix = $_POST['prix'];
$date_debut = $_POST['date_debut'];
$places = $_POST['places'];
$imagee = $_POST['imagee'];
$statut = $_POST['statut'];

$sql = "INSERT INTO formations
(intitule, descri_ption, categorie_id, formateur_id,
niveau, duree, prix, date_debut, places, imagee, statut)
VALUES
(:intitule, :descri_ption, :categorie, :formateur,
:niveau, :duree, :prix, :date_debut, :places, :imagee, :statut)";

$form = $connect->prepare($sql);

$form->execute([
    ':intitule' => $intitule,
    ':descri_ption' => $descri_ption,
    ':categorie' => $categorie_id,
    ':formateur' => $formateur_id,
    ':niveau' => $niveau,
    ':duree' => $duree,
    ':prix' => $prix,
    ':date_debut' => $date_debut,
    ':places' => $places,
    ':imagee' => $imagee,
    ':statut' => $statut
]);

header("Location: index.php");
exit;

?>
