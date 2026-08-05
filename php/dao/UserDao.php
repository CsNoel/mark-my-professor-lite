<?php

namespace dao;

require_once __DIR__ . "/../../PathHelper.php";
require_once __DIR__ . "/../types/UserType.php";
require_once __DIR__ . "/../types/UniqueError.php";
require_once __DIR__ . "/../models/User.php";

use models\User;
use PathHelper;
use SQLite3;
use types\UniqueError;
use types\UserType;

class UserDao
{
    private static ?UserDao $instance = null;
    private SQLite3 $db;

    private function __construct(string $dbPath)
    {
        $path = PathHelper::$ROOT_PATH . $dbPath;
        $this->db = new SQLite3($path);
    }

    public static function getInstance(string $dbPath): UserDao
    {
        if (self::$instance === null) {
            self::$instance = new self($dbPath);
        }
        return self::$instance;
    }

    public function checkUniqueness(User $user): array
    {
        //$statement = $this->db->prepare('SELECT * FROM users WHERE (email = :email OR neptunId = :neptunId OR username = :username) AND id != :id');
        $statement = $this->db->prepare('SELECT * FROM users WHERE (email = :email OR neptunId = :neptunId OR username = :username)');
        $statement->bindParam(':email', $user->email);
        $statement->bindParam(':neptunId', $user->neptunId);
        $statement->bindParam(':username', $user->username);
        $statement->bindParam(':id', $user->id);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        
        if ($row) {
            if ($row['email'] === $user->email) {
                //return UniqueError::EMAIL;
                $errors[] = UniqueError::EMAIL;
            }
            if ($row['neptunId'] === $user->neptunId) {
                //return UniqueError::NEPTUN_ID;
                $errors[] = UniqueError::NEPTUN_ID;
            }
            if ($row['username'] === $user->username) {
                //return UniqueError::USERNAME;
                $errors[] = UniqueError::USERNAME;
            }
        }
        else{
            $errors[] = UniqueError::NONE;
        }
        return $errors;
        // If no duplicates found, return NONE
        //return UniqueError::NONE;
    }

    public function getAll(): array
    {
        $statement = $this->db->prepare('SELECT * FROM users');
        $result = $statement->execute();
        $users = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $users[] = new User(
                $row['id'],
                $row['neptunId'],
                $row['type'],
                $row['password'],
                $row['email'],
                $row['name'],
                $row['is_admin'],
                $row['on_newsletter'],
                $row['username'],
                $row['imagePath'],
                $row['faculty'],
                $row['major'],
                $row['phonenumber']
            );
        }
        return $users;
    }

    public function createUser(User $user): ?User
    {
        
        $statement = $this->db->prepare('INSERT INTO users (neptunId, type, password, email, name, username, imagePath, faculty, major, phoneNumber) VALUES (:neptunId, :type, :password, :email, :name, :username, :imagePath, :faculty, :major, :phoneNumber)');
        $statement->bindParam(':neptunId', $user->neptunId);
        $statement->bindParam(':type', $user->type);
        $statement->bindParam(':password', $user->password);
        $statement->bindParam(':email', $user->email);
        $statement->bindParam(':name', $user->name);
        $statement->bindParam(':username', $user->username);
        $statement->bindParam(':imagePath', $user->imagePath);
        $statement->bindParam(':faculty', $user->faculty);
        $statement->bindParam(':major', $user->major);
        $statement->bindParam(':phoneNumber', $user->phoneNumber);
        
        if ($statement->execute()) {       
            $user->id = $this->db->lastInsertRowID();
            return $user;
        } else {
            return null;
        }
    }

    public function getUserByNeptunId(string $neptunId): ?User
    {
        // TODO: ADD WAYS TO FILTER TO ONLY TEACHERS BECAUSE CURRENTLY STUDENTS ARE LISTED AS TEACHERS
        $statement = $this->db->prepare('SELECT * FROM users WHERE neptunId = :id');
        $statement->bindParam(':id', $neptunId);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row) {
            return new User(
                $row['id'],
                $row['neptunId'],
                $row['type'],
                $row['password'],
                $row['email'],
                $row['name'],
                $row['is_admin'],
                $row['on_newsletter'],
                $row['username'],
                $row['imagePath'],
                $row['faculty'],
                $row['major'],
                $row['phonenumber']
            );
        } else {
            return null;
        }
    }
    public function getUserById(int $id): ?User
    {
        // TODO: ADD WAYS TO FILTER TO ONLY TEACHERS BECAUSE CURRENTLY STUDENTS ARE LISTED AS TEACHERS
        $statement = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row) {
            return new User(
                $row['id'],
                $row['neptunId'],
                $row['type'],
                $row['password'],
                $row['email'],
                $row['name'],
                $row['is_admin'],
                $row['on_newsletter'],
                $row['username'],
                $row['imagePath'],
                $row['faculty'],
                $row['major'],
                $row['phonenumber']
            );
        } else {
            return null;
        }
    }

    public function getProfessorsByColumnValue(string $searchText): array
    {
        $query = "SELECT * FROM users WHERE type = :type AND (lower(neptunId) LIKE :searchText OR lower(email) LIKE :searchText OR lower(name) LIKE :searchText OR lower(username) LIKE :searchText OR lower(faculty) LIKE :searchText OR lower(major) LIKE :searchText)";
        $statement = $this->db->prepare($query);
        $searchText = '%' . strtolower($searchText) . '%'; // Case-insensitive search
        $statement->bindParam(':searchText', $searchText);
        $userType = UserType::PROFESSOR;
        $statement->bindParam(':type', $userType);
        $result = $statement->execute();
        $users = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $users[] = new User(
                $row['id'],
                $row['neptunId'],
                $row['type'],
                $row['password'],
                $row['email'],
                $row['name'],
                $row['is_admin'],
                $row['on_newsletter'],
                $row['username'],
                $row['imagePath'],
                $row['faculty'],
                $row['major'],
                $row['phonenumber']
            );
        }
        return $users;
    }

    public function updateUser(User $user): bool
    {
        $statement = $this->db->prepare('UPDATE users SET neptunId = :neptunId, type = :type, password = :password, email = :email, name = :name, username = :username, imagePath = :imagePath, faculty = :faculty, major = :major, phoneNumber = :phoneNumber, is_admin = :isAdmin, on_newsletter = :isOnNewsletter WHERE id = :id');
        $statement->bindParam(':neptunId', $user->neptunId);
        $statement->bindParam(':type', $user->type);
        $statement->bindParam(':password', $user->password);
        $statement->bindParam(':email', $user->email);
        $statement->bindParam(':name', $user->name);
        $statement->bindParam(':isAdmin', $user->isAdmin);
        $statement->bindParam(':isOnNewsletter', $user->isOnNewsletter);
        $statement->bindParam(':username', $user->username);
        $statement->bindParam(':imagePath', $user->imagePath);
        $statement->bindParam(':faculty', $user->faculty);
        $statement->bindParam(':major', $user->major);
        $statement->bindParam(':phoneNumber', $user->phoneNumber);
        $statement->bindParam(':id', $user->id);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }

    public function deleteUser(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }
}