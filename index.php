<?php

use dao\NewsDao;
use models\News;
use models\User;
use utils\EnvReader;

require_once "./php/dao/NewsDao.php";
require_once "./php/utils/EnvReader.php";
require_once "./php/models/User.php";
require_once "./php/models/News.php";

$newsDao = NewsDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));

$news = $newsDao->getAllNews();

$user = User::getLoggedInUser();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($user === null) {
        header("Location: login.php");
        exit;
    } else if (!$user->isAdmin) {
        header("Location: hiba.php?error=" . urlencode("Nincs jogosultságod kommentet törölni!") . "&code=" . urlencode(403));
        exit;
    }

    if (isset($_POST['delete-news'])) {
        $newsId = $_POST['delete-news'];
        $newsDao->deleteNewsById($newsId);
        header("Location: {$_SERVER['PHP_SELF']}");
        exit;
    }

    $newsText = $_POST['newsText'];

    if (empty($newsText)) {
        header("Location: {$_SERVER['PHP_SELF']}");
        exit;
    }

    $newsDao->createNews(new News(null, $newsText, new DateTime()));
    header("Location: {$_SERVER['PHP_SELF']}");
}

?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>MarkMyProfessor Lite</title>

    <link rel="stylesheet" href="public/css/styles.css"/>
    <link rel="stylesheet" href="public/css/header.css"/>
    <link rel="stylesheet" href="public/css/index.css"/>

    <script src="public/scripts/jquery.min.js"></script>
    <script src="public/scripts/global.js"></script>
</head>

<body>
<?php include "php/fragments/header.php" ?>
<main>
    <div id="index-page">
        <div class="title-big">
            <span>Üdvozöljük a </span>
            <div class="banner-title">
                <span style="margin-right: 10px;">Mark My Professor</span> <span class="banner-title-ph">Lite</span>
            </div>
            <span>oldalán.</span>
        </div>
        <div id="news-container">
            <h2>Hírek</h2>
            <?php if ($user !== null and $user->isAdmin): ?>

                <form id="news-post" method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
                    <label id="news-post-label" for="news-post-text">Új hír szövege:</label>
                    <textarea name="newsText" id="news-post-text" cols="30" rows="10"></textarea>
                    <input  id="news-post-submit" class="good-button" type="submit" value="Posztolás">
                </form>

            <?php endif; ?>
            <div id="news-list">
                <?php foreach ($news as $newsItem): ?>
                    <div class="news-item">
                        <div class="news-item-text"><?= $newsItem->text ?></div>
                        <div class="news-item-date"><?= $newsItem->createdAt->format("Y. m. d. H:i") ?></div>
                        <?php if ($user !== null and $user->isAdmin): ?>
                            <form class="news-item-delete" method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
                                <input type="hidden" name="delete-news" value="<?= $newsItem->id ?>">
                                <input class="delete-button" type="submit" value="Törlés">
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</main>
</body>

</html>