<?php
include "db.php";

$numero = $_POST['numero'];
$type = $_POST['type'];
$prix = $_POST['prix'];
$statut = $_POST['statut'];

$sql = "INSERT INTO chambres (numero, type, prix, statut)
        VALUES ('$numero', '$type', '$prix', '$statut')";

mysqli_query($conn, $sql);

header("Location: Admi.php");
?>
