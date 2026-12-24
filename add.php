<?php
require __DIR__ . '/connect.php';

if(isset($_POST['submit'])){
	$petName = $_POST['petName'];
	$species = $_POST['species'];

	$sql = "INSERT INTO exam_pets(petName, species) VALUES(?, ?)";

	$stmt = $pdo->prepare($sql);
	$stmt->execute([$petName, $species]);
	
	header("Location: index.php");
	exit;
}
?>