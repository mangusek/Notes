<?php
$notes = glob('notes/*.txt');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes</title>
</head>
<body>
    <a href="note.php">New Note</a>

    <h1>NOTES</h1>

    <ul>
        <?php foreach ($notes as $note): ?>
    <?php
    $name = basename($note, '.txt');
    $lines = file($note);
    $author = trim($lines[0] ?? '');
    ?>
    <li>
        <a href="note.php?file=<?php echo urlencode($name); ?>">
            <?php echo htmlspecialchars($name); ?>
        </a>
        - <?php echo htmlspecialchars($author); ?>
    </li>
<?php endforeach; ?>
    </ul>
</body>
</html>