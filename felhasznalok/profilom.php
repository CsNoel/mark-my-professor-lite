<?php

require_once "../php/models/User.php";
require_once "../php/utils/EnvReader.php";
require_once "../php/dao/ProfessorRatingDao.php";
require_once "../php/dao/CourseRatingDao.php";
require_once "../php/dao/CourseCommentDao.php";
require_once "../php/types/UserType.php";
require_once "../php/dao/UserDao.php";
require_once "../php/types/UniqueError.php";
require_once "../php/utils/ImageUtils.php";
require_once "../PathHelper.php";

use dao\CourseCommentDao;
use dao\CourseRatingDao;
use dao\ProfessorRatingDao;
use dao\UserDao;
use models\User;
use types\UniqueError;
use types\UserType;
use utils\EnvReader;
use utils\ImageUtils;

if (!isset($_SESSION)) {
    session_start();
}

if (isset($_GET['action'])) {
    if ($_GET['action'] == 'logout') {
        session_destroy();
        header('Location: ../index.php');
        exit;
    }
}

$user = User::getLoggedInUser();

if ($user === null) {
    header('Location: ./bejelentkezes.php');
    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['delete-request'])) {
        $commentDao = CourseCommentDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));
        $courseRatingDao = CourseRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));
        $professorRatingDao = ProfessorRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));
        $userDao = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));
        $professorRatingDao->deleteRatingsByAuthorId($user->id);
        $courseRatingDao->deleteRatingsByAuthorId($user->id);
        $commentDao->deleteCommentsByAuthorId($user->id);
        $userDao->deleteUser($user->id);

        session_destroy();
        header("Location: ../index.php");
        exit;
    }

    if (isset($_POST['newsletter-subscribe'])) {
        $user->isOnNewsletter = true;
        $userDao = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));
        $userDao->updateUser($user);
        header("Location: ./profilom.php");
        exit;
    }

    if (isset($_POST['newsletter-unsubscribe'])) {
        $user->isOnNewsletter = false;
        $userDao = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));
        $userDao->updateUser($user);
        header("Location: ./profilom.php");
        exit;
    }
    $username = !empty($_POST['username'] ?? "") ? $_POST['username'] : $user->username;
    $email = !empty($_POST['email'] ?? "") ? $_POST['email'] : $user->email;
    $name = !empty($_POST['name'] ?? "") ? $_POST['name'] : $user->name;
    $neptunId = !empty($_POST['neptunId'] ?? "") ? $_POST['neptunId'] : $user->neptunId;
    $phoneNumber = !empty($_POST['phoneNumber'] ?? "") ? $_POST['phoneNumber'] : $user->phoneNumber;
    $faculty = !empty($_POST['faculty'] ?? "") ? $_POST['faculty'] : $user->faculty;
    $major = !empty($_POST['major'] ?? "") ? $_POST['major'] : $user->major;
    $image = $_FILES['image'] ?? null;
    $imagePath = $user->imagePath;

    if (isset($_POST['delete-pfp'])) {
        unlink($user->imagePath);
        $user->imagePath = null;
        $userDao = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));
        $userDao->updateUser($user);
        header("Location: ./profilom.php");
        exit;
    }

    if (is_uploaded_file($_FILES['image']['tmp_name'])) {
        $destination_path = "/public/images/profiles/" . $user->id . "." . strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));

        ImageUtils::resizeImage($_FILES["image"]["tmp_name"], "../" . $destination_path, 250, 250);

        $imagePath = $destination_path;
    }


    // Create a new User object with the submitted data
    $new_user = new User($user->id, $neptunId, $user->type, $user->password, $email, $name, $user->isAdmin, $user->isOnNewsletter, $username, $imagePath, $faculty, $major, $phoneNumber);

    // Get an instance of UserDao
    $userDao = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));

    $uniqueResult = $userDao->checkUniqueness($new_user);

    foreach($uniqueResult as $result)
    {
        if ($result === UniqueError::EMAIL) {
            echo "Email already in use.";   
        } else if ($result === UniqueError::NEPTUN_ID) {
            echo "Neptun ID already in use.";
        } else if ($result === UniqueError::USERNAME) {
            echo "Username already in use.";
        }
    }
    /*if ($uniqueResult === UniqueError::EMAIL) {
        echo "Email already in use.";
        exit;
    } else if ($uniqueResult === UniqueError::NEPTUN_ID) {
        echo "Neptun ID already in use.";
        exit;
    } else if ($uniqueResult === UniqueError::USERNAME) {
        echo "Username already in use.";
        exit;
    }*/

    // Update the user's data in the database
    $result = $userDao->updateUser($new_user);

    if ($result) {
        header("Location: ./profilom.php");
    } else {
        echo "An error occurred while updating user data.";
    }
}


?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banner</title>


    <link rel="stylesheet" href="../public/css/styles.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/profilom.css">
    <link rel="stylesheet" href="../public/css/components/professor-rating-card.css">
    <link rel="stylesheet" href="../public/css/components/professor-card.css">
    <link rel="stylesheet" href="../public/css/ertekelesek.css">
    <link rel="stylesheet" href="../public/css/components/input.css">

    <script src="../public/scripts/jquery.min.js"></script>
    <script src="../public/scripts/global.js"></script>
    <script>
    function handleFileSelect(event) {
        document.getElementById("image");
        const file = event.target.files[0];
        if (file) {
            console.log('Kiválasztott fájl:', file);
        } else {
            console.log('Nincs fájl kiválasztva.');
        }
        document.getElementById("hh").innerHTML = file.name;
        //feltölti átmenetileg
        document.getElementById("jj").src = URL.createObjectURL(event.target.files[0]);

    }
    </script>
</head>

<body>
    <?php include "../php/fragments/header.php" ?>
    <main>
        <!-- <h1 style="text-align: center;margin-top: 0px; margin-bottom: 2rem;">Profilom</h1>-->
        <div class="content">

            <div class="aside">
                <div class="user-image">
                    <img src="../<?= $user->getProfilePicture() ?>" id="jj" alt="">
                    <?php if ($user->imagePath !== NULL) : ?>
                    <form method="post" id="delete-form" enctype="multipart/form-data"
                        action="<?= $_SERVER["PHP_SELF"] ?>">
                        <input type="submit" id="delete-pfp" name="delete-pfp" />
                        <label for="delete-pfp" id="user-image-delete" class="delete-button">Profilkép törlése</label>
                    </form>
                    <?php endif; ?>
                    <form method="post" enctype="multipart/form-data" action="<?= $_SERVER["PHP_SELF"] ?>">
                        <label for="sub" id="user-image-submit" class="good-button">Mentés</label>
                        <input type="submit" id="sub" value="hhh" name="submit" />
                        <input type="file" id="image" accept="image/gif, image/jpeg, image/png" name="image"
                            onchange="handleFileSelect(event)" />
                        <label for="image" id="user-image-upload">Új kép</label>

                    </form>
                    <p id="hh"></p>
                </div>
                <div class="menu">
                    <div id="overflow">Áttekintés</div>
                    <div id="modified">Módosítás</div>
                    <div id="vel">Vélemények</div>
                </div>
            </div>
            <div class="bside">
                <div class="userdata-content" style="display: none;">
                    <div>
                        <h1>Felhasználói adatok</h1>
                    </div>
                    <div style="display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                        <div class="data">
                            <div class="userdata-type">
                                <div>Teljes név:</div>
                                <div>Felhasználónév:</div>
                                <div>E-mail cím:</div>
                                <div>Neptun kód:</div>
                                <div>Tanulmányok:</div>
                            </div>
                            <div>
                                <div><?= $user->name ?></div>
                                <div><?= $user->getUsername() ?></div>
                                <div><?= $user->email ?></div>
                                <div><?= $user->neptunId ?></div>
                                <div><?= $user->getStudies() ?></div>
                            </div>
                        </div>
                        <div style="display: flex; justify-content: right;">
                            <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
                                <input type="hidden" name="delete-request">
                                <input type="submit" class="delete-button" value="Fiók törlése">
                            </form>
                        </div>
                    </div>

                </div>
                <div class="modified-content">
                    <form method="post" action="<?= $_SERVER["PHP_SELF"] ?>" enctype="multipart/form-data">
                        <div style="display: flex; flex-direction: column; gap: 2rem;">
                            <div>
                                <h1 style="margin-bottom: 3rem;">Adatok módosítása</h1>
                            </div>
                            <div style="display: flex; justify-content: space-evenly; flex-wrap: wrap;">
                                <div class="did-floating-label-content input-group">
                                    <span class="input-group-prepend">
                                        <span class="input-group-text"><img src="../public/images/icons/user.png"
                                                alt=""></span>
                                    </span>
                                    <input class="did-floating-input" type="text" name="username" placeholder=" "
                                        value="<?= $user->username === null ? "" : $user->username ?>">
                                    <label class="did-floating-label">Felhasználónév</label>
                                </div>

                                <div class="did-floating-label-content input-group">
                                    <span class="input-group-prepend">
                                        <span class="input-group-text"><img src="../public/images/icons/email.png"
                                                alt=""></span>
                                    </span>
                                    <input class="did-floating-input" type="text" name="email" required
                                        value="<?= $user->email ?>">
                                    <label class="did-floating-label">E-mail cím</label>
                                </div>

                                <div class="did-floating-label-content input-group">
                                    <span class="input-group-prepend">
                                        <span class="input-group-text"><img src="../public/images/icons/user.png"
                                                alt=""></span>
                                    </span>
                                    <input class="did-floating-input" type="text" name="name" required placeholder=" "
                                        value="<?= $user->name ?>">
                                    <label class="did-floating-label">Teljes Név</label>
                                </div>
                                <div class="did-floating-label-content input-group">
                                    <span class="input-group-prepend">
                                        <span class="input-group-text"><img src="../public/images/icons/neptun.png"
                                                alt=""></span>
                                    </span>
                                    <input class="did-floating-input" type="text" name="neptunId" required
                                        placeholder=" " value="<?= $user->neptunId ?>">
                                    <label class="did-floating-label">Neptun-kód</label>
                                </div>
                                <div class="did-floating-label-content input-group">
                                    <span class="input-group-prepend">
                                        <span class="input-group-text"><img src="../public/images/icons/phone.png"
                                                alt=""></span>
                                    </span>
                                    <input class="did-floating-input" type="text" name="phoneNumber" placeholder=""
                                        value="<?= $user->phoneNumber === null ? "" : $user->phoneNumber ?>" />
                                    <label class="did-floating-label">Telefonszám</label>
                                </div>
                            </div>
                            <div class="stud">
                                <div class="did-floating-label-content input-group meret">
                                    <span class="input-group-prepend">
                                        <span class="input-group-text"><img src="../public/images/icons/unuversity.png"
                                                alt=""></span>
                                    </span>
                                    <select class="did-floating-select" name="faculty"
                                        onclick="this.setAttribute('value', this.value);"
                                        onchange="this.setAttribute('value', this.value);">
                                        <option value="">Nincs megadva</option>
                                        <option value="Állam- és Jogtudományi Kar - ÁJTK"
                                            <?= $user->faculty === "Állam- és Jogtudományi Kar - ÁJTK" ? "selected" : "" ?>>
                                            Állam- és Jogtudományi Kar - ÁJTK
                                        </option>
                                        <option value="Bartók Béla Művészeti Kar - BBMK"
                                            <?= $user->faculty === "Bartók Béla Művészeti Kar - BBMK" ? "selected" : "" ?>>
                                            Bartók Béla Művészeti Kar - BBMK
                                        </option>
                                        <option value="Bölcsészet- és Társadalomtudományi Kar - BTK"
                                            <?= $user->faculty === "Bölcsészet- és Társadalomtudományi Kar - BTK" ? "selected" : "" ?>>
                                            Bölcsészet- és Társadalomtudományi Kar - BTK
                                        </option>
                                        <option value="Egészségtudományi és Szociális Képzési Kar - ETSZK"
                                            <?= $user->faculty === "Egészségtudományi és Szociális Képzési Kar - ETSZK" ? "selected" : "" ?>>
                                            Egészségtudományi és Szociális Képzési Kar - ETSZK
                                        </option>
                                        <option value="Fogorvostudományi Kar - FOK"
                                            <?= $user->faculty === "Fogorvostudományi Kar - FOK" ? "selected" : "" ?>>
                                            Fogorvostudományi Kar - FOK
                                        </option>
                                        <option value="Gazdaságtudományi Kar - GTK"
                                            <?= $user->faculty === "Gazdaságtudományi Kar - GTK" ? "selected" : "" ?>>
                                            Gazdaságtudományi Kar - GTK
                                        </option>
                                        <option value="Gyógyszerésztudományi Kar - GYTK"
                                            <?= $user->faculty === "Gyógyszerésztudományi Kar - GYTK" ? "selected" : "" ?>>
                                            Gyógyszerésztudományi Kar - GYTK
                                        </option>
                                        <option value="Juhász Gyula Pedagógusképző Kar - JGYPK"
                                            <?= $user->faculty === "Juhász Gyula Pedagógusképző Kar - JGYPK" ? "selected" : "" ?>>
                                            Juhász Gyula Pedagógusképző Kar - JGYPK
                                        </option>
                                        <option value="Mérnöki Kar - MK"
                                            <?= $user->faculty === "Mérnöki Kar - MK" ? "selected" : "" ?>>
                                            Mérnöki Kar - MK
                                        </option>
                                        <option value="Mezőgazdasági Kar - MGK"
                                            <?= $user->faculty === "Mezőgazdasági Kar - MGK" ? "selected" : "" ?>>
                                            Mezőgazdasági Kar - MGK
                                        </option>
                                        <option value="Szent-Györgyi Albert Orvostudományi Kar - SZAOK"
                                            <?= $user->faculty === "Szent-Györgyi Albert Orvostudományi Kar - SZAOK" ? "selected" : "" ?>>
                                            Szent-Györgyi Albert Orvostudományi Kar - SZAOK
                                        </option>
                                        <option value="Természettudományi és Informatikai Kar - TTIK"
                                            <?= $user->faculty === "Természettudományi és Informatikai Kar - TTIK" ? "selected" : "" ?>>
                                            Természettudományi és Informatikai Kar - TTIK
                                        </option>
                                    </select>
                                    <label class="did-floating-label">Tanulmány</label>
                                </div>
                                <div class="did-floating-label-content input-group meret">
                                    <span class="input-group-prepend">
                                        <span class="input-group-text"><img src="../public/images/icons/faculty.png"
                                                alt=""></span>
                                    </span>
                                    <select class="did-floating-select" name="major">
                                        <option value="">Nincs megadva</option>
                                        <option value="biológia" <?= $user->major === "biológia" ? "selected" : "" ?>>
                                            biológia
                                        </option>
                                        <option value="biomérnöki"
                                            <?= $user->major === "biomérnöki" ? "selected" : "" ?>>
                                            biomérnöki
                                        </option>
                                        <option value="fizika" <?= $user->major === "fizika" ? "selected" : "" ?>>fizika
                                        </option>
                                        <option value="földrajz" <?= $user->major === "földrajz" ? "selected" : "" ?>>
                                            földrajz
                                        </option>
                                        <option value="földtudományi"
                                            <?= $user->major === "földtudományi" ? "selected" : "" ?>>
                                            földtudományi
                                        </option>
                                        <option value="gazdaságinformatikus"
                                            <?= $user->major === "gazdaságinformatikus" ? "selected" : "" ?>>
                                            gazdaságinformatikus
                                        </option>
                                        <option value="kémia <?= $user->major === "kémia" ? "selected" : "" ?>">kémia
                                        </option>
                                        <option value="környezetmérnöki"
                                            <?= $user->major === "környezetmérnöki" ? "selected" : "" ?>>
                                            környezetmérnöki
                                        </option>
                                        <option value="matematika"
                                            <?= $user->major === "matematika" ? "selected" : "" ?>>
                                            matematika
                                        </option>
                                        <option value="molekuláris bionika mérnöki"
                                            <?= $user->major === "molekuláris bionika mérnöki" ? "selected" : "" ?>>
                                            molekuláris bionika mérnöki
                                        </option>
                                        <option value="mérnökinformatikus"
                                            <?= $user->major === "mérnökinformatikus" ? "selected" : "" ?>>
                                            mérnökinformatikus
                                        </option>
                                        <option value="programtervező informatikus"
                                            <?= $user->major === "programtervező informatikus" ? "selected" : "" ?>>
                                            programtervező informatikus
                                        </option>
                                    </select>
                                    <label class="did-floating-label">Szak</label>
                                </div>
                            </div>

                        </div>

                        <div class="modified-buttons">
                            <input type="submit" value="Mentés" class="good-button" />
                        </div>
                    </form>
                    <form method="post" action="<?= $_SERVER["PHP_SELF"] ?>">
                        <div>
                            <h1 style="margin-bottom: 3rem;">Hírlevél</h1>
                        </div>

                        <input type="hidden"
                            name="newsletter-<?= $user->isOnNewsletter ? "unsubscribe" : "subscribe" ?>">

                        <div class="modified-buttons">
                            <input type="submit" value="<?= $user->isOnNewsletter ? "Leiratkozás" : "Feliratkozás" ?>"
                                class="<?= $user->isOnNewsletter ? "delete-button" : "good-button" ?>">
                        </div>
                    </form>
                </div>

                <div class="vel-content" style="display: none;">

                    <?php

                    $ratingDao = ProfessorRatingDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));

                    $ratings = [];

                    if ($user->type == UserType::STUDENT) {
                        $ratings = $ratingDao->getRatingByAuthorId($user->id);
                    } else {
                        $ratings = $ratingDao->getRatingsByRatedId($user->id);
                    }

                    if ($ratings === null || count($ratings) === 0) {
                    ?>
                    <h1>Még nincsen véleményed!</h1>
                    <?php } else {
                        foreach ($ratings as $rating) {
                        ?>
                    <div class="professor-rating-card">
                        <div class="professor-rating-card-header">
                            <div class="professor-rating-card-author">
                                <?php if ($user->type == UserType::STUDENT) { ?>
                                <span>Értékelted: <span class="bold"><?= $rating->rated->name ?></span></span>
                                <?php } else { ?>
                                <span><span class="bold"><?= $rating->author->name ?></span> értékelt:</span>

                                <?php } ?>
                            </div>
                        </div>
                        <div class="professor-rating-card-body">
                            <div class="rating-card-ratings">
                                <div class="rating-card-rating">
                                    <div class="professor-rating-card-range-text">
                                        <span>Követelmények</span>
                                        <span><?= $rating->requirements ?>%</span>
                                    </div>
                                    <div class="rating-range">
                                        <div class="avg-rating-fill" style="width: <?= $rating->requirements ?>%"></div>
                                    </div>
                                </div>
                                <div class="rating-card-rating">
                                    <div class="professor-rating-card-range-text">
                                        <span>Segítőkészség</span>
                                        <span><?= $rating->helpfullness ?>%</span>
                                    </div>
                                    <div class="rating-range">
                                        <div class="avg-rating-fill" style="width: <?= $rating->helpfullness ?>%"></div>
                                    </div>
                                </div>
                                <div class="rating-card-rating">
                                    <div class="professor-rating-card-range-text">
                                        <span>Felkészültség</span>
                                        <span><?= $rating->preparedness ?>%</span>
                                    </div>
                                    <div class="rating-range">
                                        <div class="avg-rating-fill" style="width: <?= $rating->preparedness ?>%"></div>
                                    </div>
                                </div>
                                <div class="rating-card-rating">
                                    <div class="professor-rating-card-range-text">
                                        <span>Előadásmód</span>
                                        <span><?= $rating->presentation ?>%</span>
                                    </div>
                                    <div class="rating-range">
                                        <div class="avg-rating-fill" style="width: <?= $rating->presentation ?>%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="professor-rating-card-text">
                                <span class="professor-rating-card-text-title">Szöveges értékelés:</span>
                                <div class="professor-rating-card-text-text"><?= $rating->text ?></div>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    }
                    ?>
                </div>

            </div>
        </div>
    </main>
</body>

</html>