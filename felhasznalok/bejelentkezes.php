<?php


session_start();

require_once '../php/dao/UserDao.php';
require_once "../php/utils/EnvReader.php";
require_once "../php/models/User.php";


use dao\UserDao;
use utils\EnvReader;

$errors = [
    "neptunid" => NULL,
    "password" => NULL
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_POST['neptunId']) || !isset($_POST['password'])) {
        header('Location: ../hiba.php?error=' . urlencode("Hibás űrlap.") . "code=" . urlencode(400));
    }

    $username = $_POST['neptunId'];
    $password = $_POST['password'];

    // Get the UserDao instance
    $userDao = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));

    // Get the user from the database
    $user = $userDao->getUserByNeptunId($username);

    if ($user) {
        // Verify the password
        if (password_verify($password, $user->password)) {
            // Store user object in the session
            if (!isset($_SESSION)) {
                session_start();
            }

            $_SESSION['user_id'] = $user->id;

            // Redirect to the home page
            header('Location: ../index.php');
            exit;
        } else {
            //echo 'Incorrect password.';
            $errors["password"] = "Hibás jelszó !";
        }
    } else {
        //echo 'User does not exist.';
        $errors["neptunid"] = "Nem létezik ilyen felhasználó !";
    }
}

?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarkMyProfessor Lite - Bejelentkezés</title>


    <link rel="stylesheet" href="../public/css/styles.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/login-singup.css">
    <link rel="stylesheet" href="../public/css/remove-defaut.css">
    <link rel="stylesheet" href="../public/css/components/input.css">

    <script src="../public/scripts/jquery.min.js"></script>
    <script src="../public/scripts/global.js"></script>
</head>

<body>

    <div class="container">

        <div class="banner-title">
            <span>Mark My Professor</span> <span class="banner-title-ph">Lite</span>
        </div>
        <h1 style="text-align: center;">Bejelentkezés</h1>
        <!--
    <div class="did-floating-label-content">
        <input class="did-floating-input" type="text" placeholder=" ">
        <label class="did-floating-label">Felhasználónév</label>
    </div>
-->
        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
            <div class="did-floating-label-content input-group">
                <span class="input-group-prepend">
                    <span class="input-group-text"><img src="/public/images/icons/user.png" alt=""></span>
                </span>
                <input class="did-floating-input" type="text" name="neptunId" required placeholder=" ">
                <label class="did-floating-label">Neptun kód</label>
            </div>
            <p class="error">
                <?= $errors["neptunid"] != NULL ? $errors["neptunid"] : ""?>
            </p>
            <div class="did-floating-label-content input-group">
                <span class="input-group-prepend">
                    <span class="input-group-text"><img src="/public/images/icons/password.png" alt=""></span>
                </span>
                <input class="did-floating-input" type="password" name="password" required placeholder=" ">
                <label class="did-floating-label">Jelszó</label>
            </div>
            <p class="error"> <?= $errors["password"] != NULL ? $errors["password"] : ""?></p>
            <div style="display: flex;justify-content: space-between; align-items: center;">
                <div class="checkbox-container">
                    <input type="checkbox" name="stay-logged-in" id="input-forget">
                    <label for="input-forget">Maradjak belejentkezve ?</label>
                </div>

                <a href="#">Elfelejtett jelszó</a>
            </div>
            <div style="display: flex;">
                <button type="submit">Bejelentkezés</button>
            </div>
            <div style="margin-top: 1rem;">
                <div>
                    <p style="display: inline-flex; margin-right: 10px;">Nincs még fiókja ?</p>
                    <a href="/felhasznalok/regisztracio.php">Regisztráció</a>
                </div>


            </div>
            <a href="../index.php">Vissza a főoldalra</a>
        </form>

        <!--
    <div class="did-floating-label-content">
        <select class="did-floating-select" onclick="this.setAttribute('value', this.value);"
            onchange="this.setAttribute('value', this.value);" value="">
            <option value=""></option>
            <option value="1">Alabama</option>
            <option value="2">Boston</option>
            <option value="3">Ohaio</option>
            <option value="4">New York</option>
            <option value="5">Washington</option>
        </select>
        <label class="did-floating-label">Select</label>
    </div>
    <div class="did-floating-label-content did-error-input">
        <input class="did-floating-input" type="text" placeholder=" ">
        <label class="did-floating-label">Sale Price</label>
    </div>
    <div class="did-floating-label-content did-error-input">
        <select class="did-floating-select" onclick="this.setAttribute('value', this.value);" value="">
            <option value=""></option>
            <option value="1">Alabama</option>
            <option value="2">Boston</option>
            <option value="3">Ohaio</option>
            <option value="4">New York</option>
            <option value="5">Washington</option>
        </select>
        <label class="did-floating-label">Select</label>
    </div>
    -->
    </div>
</body>

</html>