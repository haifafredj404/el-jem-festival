<?php
session_start();
if (!isset($_SESSION["connecte"])) {
    header("Location: login.php");
    exit;
}
?>

<?php
include('db.php');
include('includes/header.php');


// Rechercher tous les achats
$search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM tickets WHERE nom LIKE ? OR prenom LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM tickets ORDER BY date_achat DESC");
}

$tickets = $stmt->fetchAll();
?>

<section>
  <h2>Admin - Liste des Achats</h2>
  <form method="GET">
    <input type="text" name="search" placeholder="Chercher par nom..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Chercher</button>
  </form>

  <table border="1" cellpadding="10" style="margin-top: 1em;">
    <tr>
      <th>ID</th>
      <th>Nom</th>
      <th>Prénom</th>
      <th>Email</th>
      <th>Type</th>
      <th>Nombre</th>
      <th>Total</th>
      <th>Date</th>
    </tr>

    <?php foreach ($tickets as $ticket): ?>
    <tr>
      <td><?= $ticket['id'] ?></td>
      <td><?= htmlspecialchars($ticket['nom']) ?></td>
      <td><?= htmlspecialchars($ticket['prenom']) ?></td>
      <td><?= htmlspecialchars($ticket['email']) ?></td>
      <td><?= $ticket['type_ticket'] ?></td>
      <td><?= $ticket['nombre'] ?></td>
      <td><?= $ticket['prix_total'] ?> DT</td>
      <td><?= $ticket['date_achat'] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</section>

<?php include('includes/footer.php'); ?>
