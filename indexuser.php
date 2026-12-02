<?php
    session_start();

    if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
        header("Location: index.php?page=login");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"
/>
    <title>Hospify</title>
</head>
<body>
    <?php
        include ("navbaruser.php");
        include ("kontenuser.php");
        include ("footer.php");
    ?>
</body>
</html>