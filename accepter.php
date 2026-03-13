<?php
include "db.php";

$id = $_GET['id'];

mysqli_query($conn, "
    UPDATE reservations 
    SET statut = 'Acceptée' 
    WHERE id = $id
");

header("Location: Admi.php");
exit;
