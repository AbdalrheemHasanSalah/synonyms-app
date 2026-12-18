<?php

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'dbadmin';
$dbPass = getenv('DB_PASS') ?: 'unix1234';
$dbName = getenv('DB_NAME') ?: 'synonyms_db';

$searched = isset($_GET['word']);                // true after the user presses Search
$word     = $searched ? trim($_GET['word']) : '';
$synonyms = [];
$error    = '';

if ($searched) {
    if ($word === '') {
        $error = 'Please enter a word.';
    } else {
        try {
            $conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
            mysqli_set_charset($conn, 'utf8mb4');

            $stmt = mysqli_prepare($conn, 'SELECT synonym FROM synonyms WHERE word = ?');
            mysqli_stmt_bind_param($stmt, 's', $word);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            while ($row = mysqli_fetch_assoc($result)) {
                $synonyms[] = $row['synonym'];
            }

            mysqli_stmt_close($stmt);
            mysqli_close($conn);
        } catch (mysqli_sql_exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Synonyms Finder</title>
    <style>
        body   { font-family: Arial, sans-serif; background: #f2f4f8; margin: 0; }
        .box   { max-width: 480px; margin: 80px auto; background: #fff; padding: 30px;
                 border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1     { margin-top: 0; color: #333; }
        input  { width: 70%; padding: 10px; font-size: 16px; }
        button { padding: 10px 16px; font-size: 16px; cursor: pointer; }
        .ok    { color: #1a7f37; }
        .err   { color: #c62828; }
    </style>
</head>
<body>
<div class="box">
    <h1>Synonyms Finder</h1>

    <!-- ===== 4) The GUI: a form that sends the word to this same page ===== -->
    <form method="GET" action="">
        <input type="text" name="word" placeholder="Enter a word"
               value="<?= htmlspecialchars($word) ?>">
        <button type="submit">Search</button>
    </form>

    <!-- ===== 5) Show the result ===== -->
    <?php if ($error !== ''): ?>
        <p class="err"><?= htmlspecialchars($error) ?></p>
    <?php elseif ($searched && count($synonyms) > 0): ?>
        <p class="ok">Synonyms of <b><?= htmlspecialchars($word) ?></b>:</p>
        <ul>
            <?php foreach ($synonyms as $s): ?>
                <li><?= htmlspecialchars($s) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php elseif ($searched): ?>
        <p class="err">No synonym found for "<?= htmlspecialchars($word) ?>".</p>
    <?php endif; ?>
</div>
</body>
</html>