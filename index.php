<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Draw Cards</title>
</head>
<body>

    <p>Draw 2 cards</p>

    <form action="drawtwo.php" method="get">
        <input type="submit" value="Draw">
    </form>

</body>
</html>
