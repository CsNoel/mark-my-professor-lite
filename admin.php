<?php

use dao\UserDao;
use models\User;
use utils\EnvReader;

require_once __DIR__ . "/php/dao/UserDao.php";
require_once __DIR__ . "/php/utils/EnvReader.php";
require_once __DIR__ . "/php/models/User.php";

$user = User::getLoggedInUser();

if ($user === null || !$user->isAdmin) {
    header("Location: index.php");
    exit;
}

$userDao = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["toggle-admin"])) {
        $editedUser = $userDao->getUserById((int)$_POST["toggle-admin"]);

        if($editedUser === null) {
            header("Location: admin.php");
            exit;
        }

        $editedUser->isAdmin = !$editedUser->isAdmin;
        $userDao->updateUser($editedUser);
    }

    if (isset($_POST["toggle-newsletter"])) {
        $editedUser = $userDao->getUserById((int)$_POST["toggle-newsletter"]);

        if($editedUser === null) {
            header("Location: admin.php");
            exit;
        }

        $editedUser->isOnNewsletter = !$editedUser->isOnNewsletter;
        $userDao->updateUser($editedUser);
    }

    header("Location: admin.php");
    exit;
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
    <link rel="stylesheet" href="./public/css/admin.css"/>

    <script src="public/scripts/jquery.min.js"></script>
    <script src="public/scripts/global.js"></script>
</head>

<body>
<?php include "php/fragments/header.php" ?>
<main>
    <div style="display: flex; flex-direction: column; gap: 2rem; height: 100%;">
        <h1 class="title-big">
            Admin felület
        </h1>
        <div id="admin-panel">
            <div id="admin-users">
                <h2>Felhasználók</h2>
                <div id="admin-users-list">
                    <h3 class="admin-user-data-header">Név</h3>
                    <h3 class="admin-user-data-header">E-mail cím</h3>
                    <h3 class="admin-user-data-header">Admin</h3>
                    <h3 class="admin-user-data-header">Hírlevél</h3>
                <?php
                $users = $userDao->getAll();
                foreach ($users as $userData) { ?>
                    <div class="center-text admin-panel-user-data admin-panel-user-name"><?= $userData->name ?></div>
                    <div class="center-text admin-panel-user-data admin-panel-user-email"><?= $userData->email ?></div>
                    <form class="admin-panel-user-data admin-panel-user-admin" method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
                        <input type="hidden" name="toggle-admin" value="<?= $userData->id ?>"/>
                        <input type="submit" value="<?= $userData->isAdmin ? "Rang eltávolítása" : "Rang hozzáadása" ?>"
                               class="admin-subscribe-toggle-button <?= $userData->isAdmin ? "delete-button" : "good-button" ?>"
                            <?= $userData->id === $user->id ? "disabled title='Nem veheted el a saját rangod.'" : "" ?>/>
                    </form>
                    <form class="admin-panel-user-data admin-panel-user-newsletter" method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
                        <input type="hidden" name="toggle-newsletter" value="<?= $userData->id ?>"/>
                        <input type="submit" value="<?= $userData->isOnNewsletter ? "Leiratkozás" : "Feliratkozás" ?>" class="admin-subscribe-toggle-button <?= $userData->isOnNewsletter ? "delete-button" : "good-button" ?>"/>
                    </form>


                <?php } ?>
                </div>
            </div>

        </div>
    </div>

</main>
</body>

</html>