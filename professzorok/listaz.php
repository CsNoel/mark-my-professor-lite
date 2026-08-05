<?php


use dao\ProfessorRatingDao;
use dao\UserDao;
use utils\EnvReader;

require_once "../php/dao/ProfessorRatingDao.php";
require_once "../php/models/User.php";
require_once "../php/utils/EnvReader.php";
require_once "../php/dao/UserDao.php";

function addSelectAttributes(string $value): void
{
    echo "value=\"$value\"";
    if (isset($_GET["order"]) && $_GET["order"] === $value) {
        echo " selected";
    }
}

$searchQuery = $_GET["searchbar"] ?? "";
$professors = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getProfessorsByColumnValue($searchQuery);

$order = $_GET["order"] ?? "none";

if ($order === "name-asc") {
    usort($professors, function ($a, $b) {
        return strcmp($a->name, $b->name);
    });
} else if ($order === "name-desc") {
    usort($professors, function ($a, $b) {
        return strcmp($b->name, $a->name);
    });
}

?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarkMyProfessor Lite - Professzorok</title>

    <link rel="stylesheet" href="../public/css/remove-default.css">
    <link rel="stylesheet" href="../public/css/styles.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/components/professor-card.css">
    <link rel="stylesheet" href="../public/css/professors.css">


    <script src="../public/scripts/jquery.min.js"></script>
    <script src="../public/scripts/global.js"></script>
</head>

<body>
    <?php include "../php/fragments/header.php" ?>
    <main id="main-window">
        <aside id="sidebar">
            <form id="professor-search-form" action="<?= $_SERVER['PHP_SELF']?>" method="get">

                <input type="search" name="searchbar" id="professor-searchbar" placeholder="Keresés" maxlength="32" value="<?= $searchQuery ?>">
                <div id="professor-ordering-container">
                    <label for="professor-ordering">Rendezés</label>
                    <select name="order" id="professor-ordering">
                        <option value="none" selected disabled hidden>Válassz egy rendezést</option>
                        <option <?php addSelectAttributes("name-asc"); ?>>ABC szerint novekvo</option>
                        <option <?php addSelectAttributes("name-desc"); ?>>ABC szerint csokkeno</option>
                        </option>
                    </select>
                </div>
                <input type="submit" class="good-button" value="Keresés">
            </form>
            <div id="professor-list-view-buttons">
                <button id="data-view-button-grid" class="data-view-button">
                    <img class="data-view-image" src="../public/images/icons/grid.png" alt="">
                </button>
                <button id="data-view-button-list" class="data-view-button" data-state="active">
                    <img class="data-view-image" src="../public/images/icons/list.png" alt="">
                </button>
            </div>
        </aside>
        <div class="main-content">
            <section id="content">
                <div id="pclc" data-view="list">
                    <?php

                    foreach ($professors as $teacher) {
                        $average_ratings = ProfessorRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getAverageRatingsByRatedId($teacher->id);

                        $overallRequirementsRating = $average_ratings["avg_requirements"];

                        $overallHelpfulnessRating = $average_ratings["avg_helpfullness"];

                        $overallPreparednessRating = $average_ratings["avg_preparedness"];

                        $overallPresentationRating = $average_ratings["avg_presentation"];
                    ?>
                        <a href="./ertekelesek.php?professzor=<?php echo $teacher->id ?>" class="professor-card-container">
                            <div class="professor-card-header">
                                <span><span class="bold">
                                        <?php echo $teacher->name ?>
                                    </span> értékelés összegzője</span>
                            </div>
                            <div class="professor-card-info">
                                <div class="professor-card-image">
                                    <img src="../<?php echo $teacher->getProfilePicture() ?>" alt="<?php echo $teacher->name ?>">
                                </div>
                                <div class="professor-card-name">
                                    <span>
                                        <?php echo $teacher->name ?>
                                    </span>
                                </div>
                                <div class="professor-card-data-container">
                                    <div>
                                        <div>Követelmények</div>
                                        <div class="avg-rating-range">
                                            <div class="avg-rating-fill" style="width: <?= $overallRequirementsRating ?>%">
                                                <?= $overallRequirementsRating ?>
                                                %
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div>Segítőkészség</div>
                                        <div class="avg-rating-range">
                                            <div class="avg-rating-fill" style="width: <?= $overallHelpfulnessRating ?>%">
                                                <?= $overallHelpfulnessRating ?>
                                                %
                                            </div>
                                        </div>

                                    </div>
                                    <div>
                                        <div>Felkészültség</div>
                                        <div class="avg-rating-range">
                                            <div class="avg-rating-fill" style="width: <?= $overallPreparednessRating ?>%">
                                                <?= $overallPreparednessRating ?>
                                                %
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div>Előadásmód</div>
                                        <div class="avg-rating-range">
                                            <div class="avg-rating-fill" style="width: <?= $overallPresentationRating ?>%">
                                                <?= $overallPresentationRating ?>
                                                %
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="professor-card-rate">
                                <span>
                                    <?php echo $teacher->name ?>
                                </span>
                                <span>Értékelése</span>
                            </div>
                        </a>
                    <?php } ?>


                </div>
            </section>
        </div>

    </main>
</body>

</html>