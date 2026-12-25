<?php
require_once 'db.php';
$id = $_POST['id'];


$sql = "DELETE FROM formations WHERE id = :id";
$form = $connect-> prepare($sql);

$form->execute([':id' => $id]);

header("Location: index.php");
exit;
?>
