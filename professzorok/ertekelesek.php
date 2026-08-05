<?php

use dao\ProfessorRatingDao;
use dao\UserDao;
use models\ProfessorRating;
use models\User;
use types\UserType;
use utils\EnvReader;

require_once "../php/models/User.php";
require_once "../php/models/ProfessorRating.php";
require_once "../php/utils/EnvReader.php";
require_once "../php/dao/UserDao.php";
require_once "../php/dao/ProfessorRatingDao.php";
require_once "../php/types/UserType.php";

if (!isset($_GET["professzor"])) {
    header("Location: ./listaz.php");
    exit();
}

$professor = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getUserById($_GET["professzor"]);

if ($professor === null) {
    header("Location: ./listaz.php");
    exit();
}

$user = User::getLoggedInUser();

$originalRating = null;

if ($user !== null) {
    $originalRating = ProfessorRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getRatingByAuthorIdAndRatedId($user->id, $professor->id);
}

$ratings = ProfessorRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getRatingsByRatedId($professor->id);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($user === null) {
        header("Location: /felhasznalok/bejelentkezes.php");
        exit();
    }


    if (isset($_POST["delete"]) and $originalRating !== null) {
        ProfessorRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->removeRatingById($originalRating->id);
        header("Location: ./ertekelesek.php?professzor=" . $professor->id);
        exit();
    }

    if (!isset($_POST["requirements"]) || !isset($_POST["helpfulness"]) || !isset($_POST["preparedness"]) || !isset($_POST["presentation"]) || !isset($_POST["text"])) {
        header('Location: ../hiba.php?error=' . urlencode("Hibás űrlap.") . "code=" . urlencode(400));
    }


    if ($user->type !== UserType::STUDENT) {
        header('Location: ../hiba.php?error=' . urlencode("Csak diákok értékelhetnek egy tanárt.") . "code=" . urlencode(403));
    }

    $requirements = $_POST["requirements"];
    $helpfulness = $_POST["helpfulness"];
    $preparedness = $_POST["preparedness"];
    $presentation = $_POST["presentation"];
    $text = $_POST["text"];


    $rating = new ProfessorRating(null, $user->id, $_GET["professzor"], $text, $requirements, $helpfulness, $preparedness, $presentation);

    if ($originalRating !== null) {
        $rating->id = $originalRating->id;
        ProfessorRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->updateRating($rating);
    } else {
        ProfessorRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->createRating($rating);
    }

    header("Location: ./ertekelesek.php?professzor=" . $_GET["professzor"]);
}


$average_ratings = ProfessorRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getAverageRatingsByRatedId($professor->id);

$overallRequirementsRating = $average_ratings["avg_requirements"];

$overallHelpfulnessRating = $average_ratings["avg_helpfullness"];

$overallPreparednessRating = $average_ratings["avg_preparedness"];

$overallPresentationRating = $average_ratings["avg_presentation"];

?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarkMyProfessor Lite - <?= $professor->name ?></title>

    <link rel="stylesheet" href="../public/css/styles.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/ertekelesek.css">
    <link rel="stylesheet" href="../public/css/components/professor-rating-card.css">
    <link rel="stylesheet" href="../public/css/components/professor-card.css">


    <script src="../public/scripts/jquery.min.js"></script>
    <script src="../public/scripts/global.js"></script>
    <script src="../public/scripts/professzorok/ertekelesek.js" ></script>
</head>

<body>
<?php include "../php/fragments/header.php" ?>
<main id="main-window">
    <aside id="sidebar">
        <?php if ($user !== null && $user->type === UserType::STUDENT) { ?>
            <form id="rating-form" action="<?= $_SERVER['PHP_SELF'] ?>?professzor=<?= $professor->id ?>" method="post">
                <div class="rating-range-container">
                    <div class=" form-label rating-range-label">
                        <label for="requirements">Követelmények</label>
                        <span><span class="range-value"></span>%</span>
                    </div>
                    <input type="range" name="requirements" id="requirements" class="rating-range" min="0" max="100"
                            value="<?= $originalRating === null ? 0 : $originalRating->requirements ?>">
                </div>
                <div class="rating-range-container">
                    <div class=" form-label rating-range-label">
                        <label for="helpfulness">Segítőkészség</label>
                        <span><span class="range-value"></span>%</span>
                    </div>
                    <input type="range" name="helpfulness" id="helpfulness" class="rating-range" min="0" max="100"
                            value="<?= $originalRating === null ? 0 : $originalRating->helpfullness ?>">
                </div>
                <div class="rating-range-container">
                    <div class=" form-label rating-range-label">
                        <label for="preparedness">Felkészültség</label>
                        <span><span class="range-value"></span>%</span>
                    </div>
                    <input type="range" name="preparedness" id="preparedness" class="rating-range" min="0" max="100"
                            value="<?= $originalRating === null ? 0 : $originalRating->preparedness ?>">
                </div>
                <div class="rating-range-container">
                    <div class=" form-label rating-range-label">
                        <label for="presentation">Előadásmód</label>
                        <span><span class="range-value"></span>%</span>
                    </div>
                    <input type="range" name="presentation" id="presentation" class="rating-range" min="0" max="100"
                            value="<?= $originalRating === null ? 0 : $originalRating->presentation ?>">
                </div>
                <div>
                    <label for="text" class="form-label">Értékelés</label>
                    <textarea name="text" id="text" rows="10"
                              required><?= $originalRating === null ? "" : $originalRating->text ?></textarea>
                </div>
                <input id="submit-btn" type="submit" class="good-button"
                       value="<?= $originalRating === null ? "Küldés" : "Szerkesztés" ?>"/>
            </form>
            <?php if ($originalRating !== null) { ?>
                <form id="delete-rating-form" action="<?= $_SERVER['PHP_SELF'] ?>?professzor=<?= $professor->id ?>"
                      method="post">
                    <input type="hidden" name="delete" value="true">
                    <input id="delete-btn" class="delete-button" type="submit" value="Törlés"/>
                </form>
            <?php } ?>
        <?php } else if ($user !== null && $user->type === UserType::PROFESSOR) { ?>
            <div id="rating-form">
                <span>Értékelés írásához diák fiókkal jelentkezz be!</span>
            </div>
        <?php } else { ?>
            <div id="rating-form">
                <span>Értékelés írásához jelentkezz be!</span>
            </div>
        <?php } ?>
    </aside>
    <div class="main-content">
        <div id="professor-card-content">
            <div class="professor-card-container">
                <div class="professor-card-header">
                    <span><span class="bold"><?php echo $professor->name ?></span> értékelés összegzője</span>
                </div>
                <div class="professor-card-info">
                    <div class="professor-card-image">
                        <img src="../<?= $professor->getProfilePicture() ?>" alt="<?php echo $professor->name ?>">
                    </div>
                    <div class="professor-card-data-container">
                        <div>
                            <div>Követelmények</div>
                            <div class="avg-rating-range">
                                <div class="avg-rating-fill" style="width: <?= $overallRequirementsRating ?>%">
                                    <?= number_format($overallRequirementsRating) ?>%
                                </div>
                            </div>
                        </div>
                        <div>
                            <div>Segítőkészség</div>
                            <div class="avg-rating-range">
                                <div class="avg-rating-fill" style="width: <?= $overallHelpfulnessRating ?>%">
                                    <?= number_format($overallHelpfulnessRating) ?>%
                                </div>
                            </div>

                        </div>
                        <div>
                            <div>Felkészültség</div>
                            <div class="avg-rating-range">
                                <div class="avg-rating-fill" style="width: <?= $overallPreparednessRating ?>%">
                                    <?= number_format($overallPreparednessRating) ?>%
                                </div>
                            </div>
                        </div>
                        <div>
                            <div>Előadásmód</div>
                            <div class="avg-rating-range">
                                <div class="avg-rating-fill" style="width: <?= $overallPresentationRating ?>%">
                                    <?= number_format($overallPresentationRating) ?>%
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="professor-rating-card-container">
            <span id="professor-ratings-title">Értékelések:</span>
            <?php
            foreach ($ratings as $userRating) {
                $ratingAuthor = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getUserById($userRating->authorId);
                ?>

                <div class="professor-rating-card">
                    <div class="professor-rating-card-header">
                        <div class="professor-rating-card-author">
                            <span><span class="bold"><?= $ratingAuthor->getStylishNane() ?></span> értékelése:</span>
                        </div>
                    </div>
                    <div class="professor-rating-card-body">
                        <div class="rating-card-ratings">
                            <div class="rating-card-rating">
                                <div class="professor-rating-card-range-text">
                                    <span>Követelmények</span>
                                    <span><?= number_format($userRating->requirements) ?>%</span>
                                </div>
                                <div class="rating-range">
                                    <div class="avg-rating-fill"
                                         style="width: <?= number_format($userRating->requirements) ?>%"></div>
                                </div>
                            </div>
                            <div class="rating-card-rating">
                                <div class="professor-rating-card-range-text">
                                    <span>Segítőkészség</span>
                                    <span><?= number_format($userRating->helpfullness) ?>%</span>
                                </div>
                                <div class="rating-range">
                                    <div class="avg-rating-fill"
                                         style="width: <?= number_format($userRating->helpfullness) ?>%"></div>
                                </div>
                            </div>
                            <div class="rating-card-rating">
                                <div class="professor-rating-card-range-text">
                                    <span>Felkészültség</span>
                                    <span><?= number_format($userRating->preparedness) ?>%</span>
                                </div>
                                <div class="rating-range">
                                    <div class="avg-rating-fill"
                                         style="width: <?= number_format($userRating->preparedness) ?>%"></div>
                                </div>
                            </div>
                            <div class="rating-card-rating">
                                <div class="professor-rating-card-range-text">
                                    <span>Előadásmód</span>
                                    <span><?= number_format($userRating->presentation) ?>%</span>
                                </div>
                                <div class="rating-range">
                                    <div class="avg-rating-fill"
                                         style="width: <?= number_format($userRating->presentation) ?>%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="professor-rating-card-text">
                            <span class="professor-rating-card-text-title">Szöveges értékelés:</span>
                            <div class="professor-rating-card-text-text"><?= $userRating->text ?></div>
                        </div>
                    </div>
                </div>

            <?php } ?>
        </div>
    </div>

</main>
</body>

</html>