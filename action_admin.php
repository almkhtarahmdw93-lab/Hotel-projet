<?php
include "db.php";

$id = $_GET['id'];
$action = $_GET['action'];

if ($action == "accept") {
    mysqli_query($conn, "UPDATE reservations SET statut='Acceptée' WHERE id=$id");
}

if ($action == "delete") {
    mysqli_query($conn, "DELETE FROM reservations WHERE id=$id");
}

header("Location: Admi.php");
?>
