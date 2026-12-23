<?php
require __DIR__.'/connect.php';

$sql = "SELECT * FROM exam_pets";
$result = $pdo->query($sql);
$pets = $result->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pets</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Pets</h1>

    <a href="add.php">Add New Pet</a>

    <table border="1">

        <tr>
            <th>petID</th>
            <th>petName</th>
            <th>species</th>
        </tr>

        <?php foreach ($pets as $pet) { ?>

        <tr>
            <td><?php echo htmlspecialchars($pet['petID']); ?></td>
            <td><?php echo htmlspecialchars($pet['petName']); ?></td>
            <td><?php echo htmlspecialchars($pet['species']); ?></td>

        </tr>

        <?php } ?>

    </table>

</body>
</html>