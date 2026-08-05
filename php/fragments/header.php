<?php

use models\User;

require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../../PathHelper.php";

$user = User::getLoggedInUser();

function addLink(string $href): void
{
    if (isset($_SERVER['REQUEST_URI']) && parse_url($_SERVER['REQUEST_URI'])["path"] === $href) {
        echo 'href="' . PathHelper::getProjectRoot() . $href . '"data-active';
    } else {
        echo 'href="' . PathHelper::getProjectRoot() . $href . '"';
    }
}

?>

<header>
    <div class="banner">
        <div class="banner-title">
            <span>Mark My Professor</span> <span class="banner-title-ph">Lite</span>
        </div>
    </div>
    <nav>
        <div id="navbar-left" class="navbar-list">
            <a class="navbar-entry" <?php addLink("/index.php"); ?>>
                <div>Kezdőolal</div>
            </a>
            <a class="navbar-entry" <?php addLink("/professzorok/listaz.php"); ?>>
                <div>Professzorok</div>
            </a>
            <a class="navbar-entry" <?php addLink("/kurzusok/listaz.php"); ?>>
                <div>kurzusok</div>
            </a>
            <?php
            if ($user !== null) {
                ?>
                <a class="navbar-entry" <?php addLink("/felhasznalok/profilom.php"); ?>>
                    <div>Fiókom</div>
                </a>
                <?php if($user->isAdmin) { ?>
                    <a class="navbar-entry" <?php addLink("/admin.php"); ?>>
                        <div>Admin</div>
                    </a>
                <?php } ?>
            <?php } ?>
        </div>
        <div id="navbar-right" class="navbar-list">
            <?php
            if ($user !== null) {
                echo '<a class="navbar-entry" href="' . PathHelper::getProjectRoot() . '/felhasznalok/profilom.php?action=logout">Kijelentkezés</a>';
            } else {
                echo '<a class="navbar-entry" href="' . PathHelper::getProjectRoot() . '/felhasznalok/bejelentkezes.php">Bejelentkezés</a>';
            }
            ?>
        </div>
    </nav>
</header>
