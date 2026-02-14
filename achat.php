<?php include('includes/header.php'); ?>

<section>
  <h2>Buy Your Ticket</h2>
  <form action="confirmation.php" method="POST">
    <label for="nom">Last Name:</label><br>
    <input type="text" name="nom" id="nom" required><br><br>

    <label for="prenom">First Name:</label><br>
    <input type="text" name="prenom" id="prenom" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" name="email" id="email" required><br><br>

    <label for="type_ticket">Choose Ticket Type:</label><br>
    <select name="type_ticket" id="type_ticket" required>
      <option value="">- Select -</option>
      <option value="stands">stands (25 DT)</option>
      <option value="place below">place below(30 DT)</option>
    </select><br><br>

    <label for="nombre">Number of Tickets:</label><br>
    <input type="number" name="nombre" id="nombre" min="1" required><br><br>

    <button type="submit">Buy Now</button>
  </form>
</section>

<?php include('includes/footer.php'); ?>
