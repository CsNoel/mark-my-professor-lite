<?php

if (!isset($_GET['code']) || !isset($_GET['error'])) {
    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>MarkMyProfessor Lite - <?= $_GET['code'] ?></title>

    <link rel="stylesheet" href="public/css/styles.css"/>
    <link rel="stylesheet" href="public/css/header.css"/>
    <link rel="stylesheet" href="public/css/index.css"/>

    <script src="public/scripts/jquery.min.js"></script>
    <script src="public/scripts/global.js"></script>
</head>

<body>
<?php include "php/fragments/header.php" ?>
<main>
    <div style="display: flex; flex-direction: column; gap: 2rem; height: 100%;">
        <div class="title-big">
            <span>Üdvozöljük a </span>
            <div class="banner-title">
                <span style="margin-right: 10px;">Mark My Professor</span> <span class="banner-title-ph">Lite</span>
            </div>
            <span>oldalán.</span>
        </div>
        <div class="list">
            <h2>Nem várt hiba történt!</h2>
            <ul>
                <li>Hibakód: <?= $_GET['code'] ?></li>
                <li><?= $_GET['error'] ?></li>
            </ul>
        </div>
    </div>

</main>
</body>

</html>