<?php


require_once "../php/dao/CourseDao.php";
require_once "../php/utils/EnvReader.php";


use dao\CourseDao;
use utils\EnvReader;

$courses = CourseDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"))->getCoursesByGroupId();

?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarkMyProfessor Lite - Kurzusok</title>

    <link rel="stylesheet" href="../public/css/styles.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/courses.css">

    <script src="../public/scripts/jquery.min.js"></script>
    <script src="../public/scripts/global.js"></script>
    <script src="../public/scripts/courses.js"></script>
</head>

<body>
<?php include "../php/fragments/header.php" ?>
<main id="main-window">

    <div class="main-content">
        <section id="content">

            <div class="categories">
                <?php

                foreach ($courses as $group => $categories) {
                    ?>
                    <div class="course-category-container">
                        <div class="course-category-title"><?= $group ?></div>
                        <div class="course-category-list">
                            <?php
                            foreach ($categories as $category) { ?>
                                <a class="course-category" href="./ertekel.php?id=<?= $category->id ?>">
                                    <?= $category->name ?>
                                </a>
                            <?php } ?>
                        </div>
                    </div>

                <?php } ?>


            </div>
        </section>
    </div>

</main>
</body>

</html>