<?php
require __DIR__ . "/connect.php";

$stmt = $pdo->query("SELECT * FROM exam_pets");
$pets = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
  <title>Pets</title>
  <link rel = 'stylesheet' href='style.css'>
</head>
<body>
  <h1>Page about Pets</h1>

  <h2>Add Pet</h2>
  <form action='add.php' method="POST">
    <label>Pet Name: </label>
    <input type='text' name='petName'>

    <select name='species'>
      <option value=''>Choose pet species</option>
      <option value='dog'>Dog</option>
      <option value='cat'>Cat</option>
      <option value='other'>Other</option>
    </select>

    <button type='submit' name='submit'>Add Pet</button>
  </form>

  <h2>All listed pets:</h2>

  <section class='flex-cards'>
    <?php foreach($pets as $pet){?>
      <div class='card'>
        <h3>Name: <?php echo htmlspecialchars($pet['petName']) ?></h3>
        <p>Species: <?php echo htmlspecialchars($pet['species']) ?></p>
      </div>
    <?php } ?>
  </section>
</body>
</html>