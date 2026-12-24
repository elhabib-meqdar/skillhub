<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer les informations du formulaire
    $id = $_POST['id'];
    $intitule = $_POST['intitule'];
    $categorie_id = $_POST['categorie_id'];
    $formateur_id = $_POST['formateur_id'];
    $niveau = $_POST['niveau'];
    $duree = $_POST['duree'];
    $prix = $_POST['prix'];
    $date_debut = $_POST['date_debut'];
    $places = $_POST['places'];
    $imagee = $_POST['imagee'];
    $statut = $_POST['statut'];
    $description = $_POST['descri_ption'];

    // Modifier la formation dans la base de données
    $sql = "UPDATE formations SET
        intitule = :intitule,
        categorie_id = :categorie_id,
        formateur_id = :formateur_id,
        niveau = :niveau,
        duree = :duree,
        prix = :prix,
        date_debut = :date_debut,
        places = :places,
        imagee = :imagee,
        statut = :statut,
        descri_ption = :description
        WHERE id = :id";

    $stmt = $connect->prepare($sql);

    $stmt->execute([
        ':intitule' => $intitule,
        ':categorie_id' => $categorie_id,
        ':formateur_id' => $formateur_id,
        ':niveau' => $niveau,
        ':duree' => $duree,
        ':prix' => $prix,
        ':date_debut' => $date_debut,
        ':places' => $places,
        ':imagee' => $imagee,
        ':statut' => $statut,
        ':description' => $description,
        ':id' => $id
    ]);

    // Retourner vers index.php
    header('Location: index.php?modifie=1');
    exit;
}
?>
