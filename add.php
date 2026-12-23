<?php
require __DIR__. '/connect.php';

if (isset($_POST['submit'])) {

    $petName = trim($_POST['petName']);
    $species = trim($_POST['species']);

    $sql = "INSERT INTO exam_pets (petName, species)
                VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$petName, $species]);

    header("Location: index.php");
    exit;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Pet</title>
</head>

<body>

    <h1>Add New Pet</h1>

    <form method="POST" action="">

        <label>Pet Name:</label>
        <input type="text" name="title" required>
        <br><br>

        <label>Species:</label>
        <select name="species" required>
            <option value="">Select Species</option>
            <option value="Dog">Dog</option>
            <option value="Cat">Cat</option>
            <option value="Other">Other</option>
        </select>
        <br><br>

        <button type="submit" name="submit">Add Pet</button>

    </form>

    <a href="index.php">Back to Home</a>

</body>
</html>