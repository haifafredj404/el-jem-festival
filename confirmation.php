<?php
include('includes/header.php');
include('db.php');


// Récupérer les données du formulaire ewl haja tappelihm 
$nom = htmlspecialchars($_POST['nom'] ?? '');
$prenom = htmlspecialchars($_POST['prenom'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$type_ticket = $_POST['type_ticket'] ?? '';
$nombre = intval($_POST['nombre'] ?? 0);

// bch y5arjlk prix hasb choix
$prix_par_ticket = 0;
if ($type_ticket === 'stands') {
    $prix_par_ticket = 25;
} elseif ($type_ticket === 'place below') {
    $prix_par_ticket = 30;
}

// bch tvalidi 
if (!$nom || !$prenom || !$email || !$type_ticket || $nombre <= 0 || $prix_par_ticket === 0) {
    echo "<p style='color:red; text-align:center;'>Invalid data. Please go back and fill the form correctly.</p>";
    include('includes/footer.php');
    exit();
}

$prix_total = $prix_par_ticket * $nombre;
// Enregistrement fi db 
$stmt = $pdo->prepare("INSERT INTO tickets (nom, prenom, email, type_ticket, nombre, prix_total) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$nom, $prenom, $email, $type_ticket, $nombre, $prix_total]);

?>


<section style="text-align:center; padding: 2em;">
  <h2>Thank you for your purchase, <?= $prenom . ' ' . $nom ?>!</h2>
  <p>You ordered <strong><?= $nombre ?></strong> ticket(s) of type <strong><?= htmlspecialchars($type_ticket) ?></strong>.</p>
  <p>Price per ticket: <strong><?= $prix_par_ticket ?> DT</strong></p>
  <p><strong>Total Price: <?= $prix_total ?> DT</strong></p>
  <p>A confirmation email has been sent to: <strong><?= $email ?></strong></p>

  <h3>Your Ticket Receipt</h3>
  <div style="border: 2px dashed #e91e63; padding: 1em; margin: 1em auto; max-width: 400px; text-align:left;">
    <p><strong>Name:</strong> <?= $prenom . ' ' . $nom ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>
    <p><strong>Ticket Type:</strong> <?= ($type_ticket === 'stands') ? 'stands' : 'Place below' ?></p>
    <p><strong>Number of Tickets:</strong> <?= $nombre ?></p>
    <p><strong>Total Price:</strong> <?= $prix_total ?> DT</p>
    <p><strong>Date:</strong> <?= date('d/m/Y H:i') ?></p>
    <p><em>Thank you for supporting El Jem Festival!</em></p>
  </div>

  <a href="index.php" style="display:inline-block; margin-top:2em; background:#e91e63; color:#fff; padding:0.75em 1.5em; border-radius:8px; text-decoration:none;">Back to Home</a>
</section>

<?php include('includes/footer.php'); ?>
