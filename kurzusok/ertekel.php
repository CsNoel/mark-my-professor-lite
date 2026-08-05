<?php

use dao\CourseCommentDao;
use dao\CourseDao;
use dao\CourseRatingDao;
use dao\UserDao;
use models\CourseComment;
use models\CourseRating;
use models\User;
use types\UserType;
use utils\EnvReader;

require_once "../php/models/User.php";
require_once "../php/dao/CourseDao.php";
require_once "../php/dao/CourseRatingDao.php";
require_once "../php/dao/CourseCommentDao.php";
require_once "../php/dao/UserDao.php";
require_once "../php/utils/EnvReader.php";
require_once "../php/models/CourseRating.php";
require_once "../php/models/Course.php";
require_once "../php/models/CourseComment.php";
require_once "../php/models/CourseGroup.php";
require_once "../php/types/UserType.php";


if (!isset($_GET["id"])) {
    header("Location: ./listaz.php");
    exit();
}

$user = User::getLoggedInUser();

$course = CourseDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getCourseById($_GET["id"], true);
$userRating = null;
$comments = CourseCommentDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getCommentsByCourseId($course->id);

if ($user !== null) {
    $userRating = CourseRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getRating($course->id, $user->id);
}



if ($course === null) {
    header("Location: ./listaz.php");
    exit();
}




if (isset($_POST["delete-comment"])) {
    if ($user === null) {
        header("Location: ./login.php");
        exit();
    }

    $commentId = $_POST["delete-comment"];

    $courseCommentDao = CourseCommentDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));

    $authorId = $courseCommentDao->getCommentById($commentId)->authorId;

    if ($authorId !== $user->id) {
        header('Location: ../hiba.php?error=' . urlencode("Nem törölheted más kommentjét!") . "code=" . urlencode(403));
        exit();
    }
    unlink("../" . $courseCommentDao->getCommentById($commentId)->image_path);
    $courseCommentDao->removeCommentById($commentId);


    header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $course->id);
    exit();
}

if (isset($_POST["comment"])) {
    if ($user === null) {
        header("Location: ./login.php");
        exit();
    }

    if ($user->type !== UserType::STUDENT) {
        header('Location: ../hiba.php?error=' . urlencode("Csak diákok kommentelhetnek tanárokhoz.") . "code=" . urlencode(403));
        exit();
    }

    $comment = $_POST["comment"];

    $courseComment = new CourseComment(null, $course->id, $user->id, $comment, NULL);
    CourseCommentDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->createComment($courseComment);

    $image = $_FILES['image'] ?? null;
    $destination_path = "/public/images/course/" . $courseComment->id . "." . strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
    if (is_uploaded_file($_FILES['image']['tmp_name'])) {

        move_uploaded_file($_FILES['image']['tmp_name'], "../" . $destination_path);
        $courseComment->image_path = $destination_path;
    }


    CourseCommentDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->updateCommentById($courseComment);
    header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $course->id);
    exit();
}

if (isset($_POST["delete"]) and $userRating !== null) {
    if ($user === null) {
        header("Location: ./login.php");
        exit();
    }

    CourseRatingDao::getInstance(
        EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH")
    )->removeRatingById($userRating->id);

    header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $course->id);
    exit();
}

if (isset($_POST["rating"])) {
    if ($user === null) {
        header("Location: ../felhasznalok/bejelentkezes.php");
        exit();
    }
    $rating = $_POST["rating"];


    if ($userRating !== null) {
        $userRating->rating = $rating;
        CourseRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->updateRating($userRating);
    } else {
        $courseRating = new CourseRating(null, $course->id, $user->id, $rating);
        CourseRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->createRating($courseRating);
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $course->id);
    exit();
}

if (isset($_POST["image"])) {
    if (is_uploaded_file($_FILES['image']['tmp_name'])) {
        $destination_path = "../public/images/course/" . $user->id . "." . strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));

        //ImageUtils::resizeImage($_FILES["image"]["tmp_name"], $_SERVER["DOCUMENT_ROOT"] . $destination_path, 250, 250);

        $imagePath = $destination_path;
        move_uploaded_file($_FILES['image']['tmp_name'], $destination_path);
    }
}

$overallRating = CourseRatingDao::getInstance(
    EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH")
)->getAverageRatingByCourseId($course->id);

?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarkMyProfessor Lite - <?= $course->name ?></title>

    <link rel="stylesheet" href="../public/css/styles.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/kurzus-ertekeles.css">
    <link rel="stylesheet" href="../public/css/ertekelesek.css">
    <link rel="stylesheet" href="../public/css/components/professor-rating-card.css">
    <link rel="stylesheet" href="../public/css/components/professor-card.css">
    <link rel="stylesheet" href="../public/css/course.css">

    <script src="../public/scripts/jquery.min.js"></script>
    <script src="../public/scripts/global.js"></script>
    <script src="../public/scripts/professzorok/ertekelesek.js"></script>

    <script>
        function handleFileSelect(event) {
            document.getElementById("image");
            const file = event.target.files[0];
            if (file) {
                console.log('Kiválasztott fájl:', file);
            } else {
                console.log('Nincs fájl kiválasztva.');
            }
            document.getElementById("szoveg").innerHTML = file.name;
            //feltölti átmenetileg
            document.getElementById("atmenetikep").src = URL.createObjectURL(event.target.files[0]);

        }
    </script>

</head>

<body>
    <?php include "../php/fragments/header.php" ?>
    <main id="main-window">
        <aside id="sidebar">
            <?php if ($user !== null) { ?>
                <?php if ($user->type === UserType::STUDENT) { ?>
                    <form id="rating-form" enctype="multipart/form-data" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>?id=<?= $course->id ?>" method="post">
                        <div class="rating-range-container">
                            <div class=" form-label rating-range-label">
                                <label for="requirements">Óra értékelése</label>
                                <span><span class="range-value"></span>%</span>
                            </div>
                            <input type="range" name="rating" id="requirements" class="rating-range" min="0" max="100" value="<?= $userRating === null ? 0 : $userRating->rating ?>" />
                        </div>
                        <input class="good-button" type="submit" value="<?= $userRating === null ? "Küldés" : "Szerkesztés" ?>" />
                    </form>
                    <?php if ($userRating !== null) { ?>
                        <form id="delete-rating-form" enctype="multipart/form-data" action="<?= $_SERVER['PHP_SELF'] ?>?id=<?= $course->id ?>" method="post">
                            <input type="hidden" name="delete" value="true">
                            <input id="delete-btn" class="delete-button" type="submit" value="Törlés" />
                        </form>
                    <?php } ?>
                <?php } else { ?>
                    <div id="rating-form">
                        <p>Kurzus értékeléséhez jelentkezz be hallgatóként!</p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div id="rating-form">
                    <p>A kurzus értékeléséhez jelentkezz be!</p>
                </div>
            <?php } ?>
        </aside>
        <div class="main-content">
            <div id="course-info-container">
                <h1><?= $course->name ?> <span id="course-info-category">(<?= $course->group->name ?>)</span></h1>
                <div id="course-info-description-container">
                    <h2>Leírás</h2>
                    <p><?= $course->description ?></p>
                </div>

                <h2>Átlag értékelés</h2>
                <div id="category-info-rating">
                    <div style="width: <?= number_format($overallRating) ?>%"><?= number_format($overallRating) ?>%
                    </div>
                </div>
            </div>

            <div id="send-comment-container">
                <?php
                if ($user === null) { ?>
                    <div id="login-to-comment">
                        <p>A kommenteléshez jelentkezz be!</p>
                    </div>
                <?php } else if ($user->type === UserType::STUDENT) { ?>

                    <form id="send-comment-form" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>?id=<?= $course->id ?>" method="POST" enctype="multipart/form-data">
                        <label for="comment">Hozzászólás</label>
                        <textarea id="comment" name="comment" class="textarea-auto-height"></textarea>
                        <div style="display: flex; justify-content: center; align-items: normal;">
                            <img style="width: 20vw;" alt="" id="atmenetikep">
                        </div>
                        <label for="image" id="image-upload">Kép feltöltése</label>
                        <div id="szoveg"></div>
                        <input style=" display: none;" type="file" id="image" name="image" onchange="handleFileSelect(event)">
                        <input type="submit" class="good-button" value="Küldés">

                    </form>
                <?php } else { ?>
                    <div id="login-to-comment">
                        <p>A kommenteléshez jelentkezz be hallgatóként!</p>
                    </div>
                <?php } ?>
            </div>

            <div id="comments-container">
                <?php
                foreach ($comments as $comment) {
                    $commentAuthor = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getUserById($comment->authorId);
                    $authorRating = null;
                    $hh = CourseCommentDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getCommentById($comment->id);
                    if ($commentAuthor !== null) {
                        $authorRating = CourseRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getRating($course->id, $commentAuthor->id);
                    }
                ?>
                    <div class="rating-card">
                        <div class="rating-card-header">
                            <div class="rating-card-title">
                                <span class="rating-card-author"><?= $commentAuthor === null ? "Törölt fiók" : $commentAuthor->getStylishNane() ?></span>
                                hozzászólása
                            </div>
                            <?php if ($user !== null and $commentAuthor->id === $user->id) { ?>
                                <form enctype="multipart/form-data" action="<?= $_SERVER['PHP_SELF'] ?>?id=<?= $course->id ?>" method="post">
                                    <input type="hidden" name="delete-comment" value="<?= $comment->id ?>">
                                    <input type="submit" class="delete-button" value="Törlés">
                                </form>
                            <?php } ?>
                        </div>
                        <?php if ($authorRating !== null) { ?>
                            <div class="rating-card-rating">
                                <div style="width: <?= $authorRating->rating ?>%"> <?= $authorRating->rating ?>%</div>
                            </div>
                        <?php } ?>
                        <div class="rating-card-text">
                            <?= $comment->text ?>
                        </div>
                        <?php if ($hh->image_path !== null) : ?>
                            <div style="display: flex; justify-content: center; ">
                                <img style="width: 40vw;" src="../<?= $hh->image_path ?>" alt="comment-image">
                            </div>
                        <?php endif ?>
                    </div>
                <?php } ?>
            </div>

        </div>

    </main>
</body>

</html>