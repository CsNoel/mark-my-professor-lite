<?php

namespace models;

use dao\UserDao;
use utils\EnvReader;

require_once __DIR__ . "/../../PathHelper.php";
require_once __DIR__ . "/../dao/UserDao.php";
require_once __DIR__ . "/../utils/EnvReader.php";

class User
{
    public ?int $id;
    public string $neptunId;
    public string $type;
    public string $password;
    public string $email;
    public string $name;

    public bool $isAdmin;
    public bool $isOnNewsletter;

    public ?string $username;
    public ?string $imagePath;
    public ?string $faculty;
    public ?string $major;
    public ?string $phoneNumber;

    public function __construct(
        ?int    $id,
        string  $neptunId,
        string  $type,
        string  $password,
        string  $email,
        string  $name,
        bool $isAdmin,
        bool $isOnNewsletter,
        ?string $username = null,
        ?string $imagePath = null,
        ?string $faculty = null,
        ?string $major = null,
        ?string $phoneNumber = null
    )
    {
        $this->id = $id;
        $this->neptunId = $neptunId;
        $this->type = $type;
        $this->password = $password;
        $this->email = $email;
        $this->name = $name;
        $this->isAdmin = $isAdmin;
        $this->isOnNewsletter = $isOnNewsletter;
        $this->username = $username;
        $this->imagePath = $imagePath;
        $this->faculty = $faculty;
        $this->major = $major;
        $this->phoneNumber = $phoneNumber;
    }

    public static function getLoggedInUser(): ?User
    {
        if (!isset($_SESSION)) {
            session_start();
        }

        if (isset($_SESSION["user_id"])) {
            return UserDao::getInstance(
                EnvReader::getInstance(EnvReader::$ENV_PATH)->getString("DB_PATH")
            )->getUserById($_SESSION["user_id"]);
        }

        return null;
    }

    public function getStylishNane(): string
    {
        if ($this->username !== null) {
            return $this->username;
        }

        return $this->name;
    }

    public function getPhoneNumber(): string
    {
        if ($this->phoneNumber !== null) {
            return $this->phoneNumber;
        }

        return "nincs megadva";
    }

    public function getUsername(): string
    {
        if ($this->username !== null) {
            return $this->username;
        }

        return "nincs";
    }

    public function getStudies(): string
    {
        $hasFaculty = $this->faculty !== null;
        $hasMajor = $this->major !== null;

        if ($hasFaculty && $hasMajor) {
            return $this->faculty . " - " . $this->major;
        } else if ($hasFaculty) {
            return $this->faculty;
        } else if ($hasMajor) {
            return $this->major;
        }

        return "nincs megadva";
    }

    public function getProfilePicture(): string
    {
        return $this->imagePath === null ?
            "/public/images/placeholder/professor_image.png" :
            $this->imagePath;
    }
}