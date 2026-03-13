<?php
include "db.php";

$nom = $_POST['nom'];
$email = $_POST['email'];
$date_arrivee = $_POST['date_arrivee'];
$date_depart = $_POST['date_depart'];
$chambre = $_POST['chambre'];

$sql = "INSERT INTO reservations 
(nom, email, date_arrivee, date_depart, chambre)
VALUES ('$nom','$email','$date_arrivee','$date_depart','$chambre')";

mysqli_query($conn, $sql);

header("Location: reservation.php?success=1");
?>
