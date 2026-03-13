
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réservation de chambre</title>
    <link rel="stylesheet" href="reserve.css">
</head>
<body>

<div class="container">
    <h1>Réserver une chambre</h1>

   
    <form class="card" method="POST" action="save_reservation.php">
    <h2>Détails de la réservation</h2>

    <label>Date d'arrivée</label>
    <input type="date" name="date_arrivee" required>

    <label>Date de départ</label>
    <input type="date" name="date_depart" required>

    <label>Nom du client</label>
    <input type="text" name="nom" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <input type="hidden" name="chambre" value="101">

    <button type="submit"> Reserver</button>
</form>

</div>

</body>
</html>
 