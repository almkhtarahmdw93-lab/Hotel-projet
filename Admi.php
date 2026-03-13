<?php
include "db.php";

// ── Handle adding a new reservation manually by admin ───────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_reservation'])) {
    $nom          = $_POST['nom'] ?? '';
    $email        = $_POST['email'] ?? '';
    $chambre      = $_POST['chambre'] ?? '';
    $date_arrivee = $_POST['date_arrivee'] ?? '';
    $date_depart  = $_POST['date_depart'] ?? '';
    $statut       = 'Confirmée'; // or 'En attente' — your choice

    if (!empty($nom) && !empty($email) && !empty($chambre) && !empty($date_arrivee) && !empty($date_depart)) {
        $stmt = $conn->prepare("
            INSERT INTO reservations (nom, email, chambre, date_arrivee, date_depart, statut)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("ssssss", $nom, $email, $chambre, $date_arrivee, $date_depart, $statut);
        $stmt->execute();
        $stmt->close();

        // Optional: redirect to avoid form resubmission
        header("Location: Admi.php?success=1");
        exit;
    }
}

// ── Fetch all reservations ───────────────────────────────────────────────────────
$result = mysqli_query($conn, "SELECT * FROM reservations ORDER BY id DESC");

// ── Simple stats (dynamic) ───────────────────────────────────────────────────────
$total_chambres   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM chambres"))[0] ?? 0;
$total_reservations = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM reservations"))[0] ?? 0;

// You can improve these two queries depending on your real logic
$disponibles = 12; // ← placeholder — replace with real query
$reservees   = 8;  // ← placeholder — replace with real query
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="Admis.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>
<div class="container">

    <h1>Tableau de bord – Administrateur</h1>

    <!-- Statistiques -->
    <div class="stats">
        <div class="card">
            <h2>Chambres</h2>
            <p><?= $total_chambres ?></p>
        </div>
        <div class="card">
            <h2>Disponibles</h2>
            <p><?= $disponibles ?></p>
        </div>
        <div class="card">
            <h2>Réservées</h2>
            <p><?= $reservees ?></p>
        </div>
        <div class="card">
            <h2>Réservations</h2>
            <p><?= $total_reservations ?></p>
        </div>
    </div>

    <!-- Ajouter une réservation manuellement -->
    <section>
        <h2>Ajouter une réservation</h2>
        <?php if (isset($_GET['success'])): ?>
            <p style="color: green; font-weight: bold;">Réservation ajoutée avec succès !</p>
        <?php endif; ?>

        <form method="POST" class="form">
            <input type="text"     name="nom"           placeholder="Nom du client"       required>
            <input type="email"    name="email"         placeholder="Email"               required>
            <input type="text"     name="chambre"       placeholder="N° ou type chambre" required>
            <input type="date"     name="date_arrivee"  required>
            <input type="date"     name="date_depart"   required>
            <button type="submit" name="add_reservation">Ajouter</button>
        </form>
    </section>

   

    <!-- Liste des réservations -->
    <section>
        <h2>Liste des réservations</h2>

        <table>
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Email</th>
                    <th>Chambre</th>
                    <th>Arrivée</th>
                    <th>Départ</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nom']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['chambre']) ?></td>
                    <td><?= htmlspecialchars($row['date_arrivee']) ?></td>
                    <td><?= htmlspecialchars($row['date_depart']) ?></td>
                    <td><?= htmlspecialchars($row['statut']) ?></td>
                    <td>
                        <?php if ($row['statut'] === 'En attente'): ?>
                            <a href="action_admin.php?id=<?= $row['id'] ?>&action=accept"> <i class="fa-solid fa-circle-check"></i> Accepter</a>
                        <?php endif; ?>
                        <a href="action_admin.php?id=<?= $row['id'] ?>&action=delete" onclick="return confirm('Confirmer la suppression ?')"><i class="fa-solid fa-delete-left"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>

                <?php if (mysqli_num_rows($result) === 0): ?>
                <tr>
                    <td colspan="7" style="text-align:center;">Aucune réservation pour le moment</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

</div>
</body>
</html>