<?php


require_once "../php/models/User.php";
require_once "../php/utils/EnvReader.php";
require_once "../php/dao/UserDao.php";
require_once "../php/types/UniqueError.php";
require_once "../php/types/UserType.php";

use dao\UserDao;
use models\User;
use types\UniqueError;
use types\UserType;
use utils\EnvReader;
$errors = [
    "email" => NULL,
    "password" => NULL,
    "neptunid" => NULL
];
$vanhiba = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['email']) || !isset($_POST['fullname']) || !isset($_POST['neptunId']) || !isset($_POST['password']) || !isset($_POST['passwordConfirm']) || !isset($_POST['userType'])) {
        header('Location: ../hiba.php?error=' . urlencode("Hibás űrlap.") . "code=" . urlencode(400));
    }

    $errors = [
        "email" => NULL,
        "password" => NULL,
        "neptunid" => NULL
    ];
    $email = $_POST['email'];
    $fullname = $_POST['fullname'];
    $neptunId = $_POST['neptunId'];
    $password = $_POST['password'];
    $passwordConfirm = $_POST['passwordConfirm'];
    $userType = $_POST['userType'];


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format!";
    }
    if (strlen($password) < 8) {
        $errors["password"] = " legalább 8 karaktert,";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors["password"] .= " kisbetűt,";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors["password"] .= " nagybetűt,";
    }
    if (!preg_match('/\d/', $password)) {
        $errors["password"] .= " számot,";
    }
    if (!preg_match('/[@$!%*?&-]/', $password)) {
        $errors["password"] .= " speciális karaktert.";
    }
    //"A jelszónak tartalmaznia kell kisbetűt, nagybetűt, számot és speciális karaktert."


    if ($password !== $passwordConfirm) {
        $errors["password"] = "A jelszavak nem egyeznek!";
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $userDao = UserDao::getInstance(EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH"));

    $user = new User(null, $neptunId, $userType, $hashedPassword, $email, $fullname, false, false, null, null, null, null, null);
    
    $uniqueErrors = $userDao->checkUniqueness($user);
    
    foreach($uniqueErrors as $result){
        if($result === UniqueError::EMAIL){
            $errors["email"] = "Email already exists!";
        }
        if($result === UniqueError::NEPTUN_ID){
            $errors["neptunid"] = "Neptun ID already exists!";
        }
    }

    
    if ($errors["neptunid"] == NULL && $errors["email"] == NULL && $errors["password"] == NULL) {
        $user = $userDao->createUser($user);


        header("Location: ./bejelentkezes.php");
        var_dump($user);

        exit;
    }
    
    //$user = $userDao->createUser($user);
    //header("Location: ./bejelentkezes.php");
}

?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarkMyProfessor Lite - Regisztráció</title>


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
        <h1 style="text-align: center;">Regisztráció</h1>
        <!--
    <div class="did-floating-label-content">
        <input class="did-floating-input" type="text" placeholder=" ">
        <label class="did-floating-label">Felhasználónév</label>
    </div>
-->
        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
            <div class="did-floating-label-content input-group">
                <span class="input-group-prepend">
                    <span class="input-group-text"><img src="/public/images/icons/email.png" alt=""></span>
                </span>
                <input class="did-floating-input" type="text" name="email" required placeholder=" ">
                <label class="did-floating-label">E-mail cím</label>

            </div>
            <p class="error"> <?= $errors["email"] != "email" ? $errors["email"] :""?></p>
            <div class="did-floating-label-content input-group">
                <span class="input-group-prepend">
                    <span class="input-group-text"><img src="/public/images/icons/user.png" alt=""></span>
                </span>
                <input class="did-floating-input" type="text" name="fullname" required placeholder=" ">
                <label class="did-floating-label">Teljes név</label>
            </div>
            <div class="did-floating-label-content input-group">
                <span class="input-group-prepend">
                    <span class="input-group-text"><img src="/public/images/icons/neptun.png" alt=""></span>
                </span>
                <input class="did-floating-input" type="text" name="neptunId" required placeholder=" ">
                <label class="did-floating-label">Neptun kód</label>
            </div>
            <p class="error"> <?= $errors["neptunid"] != null ? $errors["neptunid"] :""?></p>
            <div class="did-floating-label-content input-group">
                <span class="input-group-prepend">
                    <span class="input-group-text"><img src="/public/images/icons/password.png" alt=""></span>
                </span>
                <input class="did-floating-input" type="password" name="password" required placeholder=" ">
                <label class="did-floating-label">Jelszó</label>
            </div>
            <p class="error">
                <?= $errors["password"] != null && $errors["password"] != "A jelszavak nem egyeznek!" ? "A jelszó nem tartalmaz: ".$errors["password"]: ($errors["password"] != null ? "A jelszavak nem egyeznek!" : "")?>
            </p>
            <div class="did-floating-label-content input-group">
                <span class="input-group-prepend">
                    <span class="input-group-text"><img src="/public/images/icons/password.png" alt=""></span>
                </span>
                <input class="did-floating-input" type="password" name="passwordConfirm" required placeholder=" ">
                <label class="did-floating-label">Jelszó újra</label>
            </div>

            <div class="radio-button">
                <input type="radio" name="userType" id="student" value="<?= UserType::STUDENT ?>" checked>
                <label for="student" style="display: flex;">
                    <span style="display: flex;">
                        <span class="radio-circle">
                            <span class="radio-circle-in"></span>
                        </span>
                        <span class="radio-text">Hallgato</span>
                    </span>
                </label>
                <input type="radio" name="userType" id="teacher" value="<?= UserType::PROFESSOR ?>">
                <label for="teacher">
                    <span style="display: flex;">
                        <span class="radio-circle">
                            <span class="radio-circle-in"></span>
                        </span>
                        <span class="radio-text">Tanár</span>
                    </span>
                </label>
            </div>

            <div style="display: flex;justify-content: space-between; align-items: center;">
                <div class="checkbox-container">
                    <input type="checkbox" name="stay-logged-in" id="input-forget">
                    <label for="input-forget">Maradjak belejentkezve ?</label>
                </div>
            </div>
            <div style="display: flex;">
                <button type="submit">Regisztráció</button>
            </div>
            <div style="margin-top: 1rem;">
                <div>
                    <p style="display: inline-flex; margin-right: 10px;">Van már fiókja ?</p>
                    <a href="/felhasznalok/bejelentkezes.php">Bejelentkezés</a>
                </div>
                <div>
                    <p style="display: inline-flex; margin-right: 10px;">A regisztrációval Ön elfogadja a </p><a
                        href="">Általános
                        Szerződési Feltételeinket</a>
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