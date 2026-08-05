<?php

namespace dao;

require_once __DIR__ . "/../../PathHelper.php";
require_once __DIR__ . "/../models/ProfessorRating.php";
require_once __DIR__ . "/../models/User.php";

use models\ProfessorRating;
use models\User;
use PathHelper;
use SQLite3;

class ProfessorRatingDao
{
    private static ?ProfessorRatingDao $instance = null;
    private SQLite3 $db;

    private function __construct(string $dbPath)
    {
        $path = PathHelper::$ROOT_PATH . $dbPath;
        $this->db = new SQLite3($path);
    }

    public static function getInstance(string $dbPath): ProfessorRatingDao
    {
        if (self::$instance === null) {
            self::$instance = new self($dbPath);
        }
        return self::$instance;
    }

    public function getAverageRatingsByRatedId(int $ratedId): array
    {
        $sql = 'SELECT
            AVG(requirements) as avg_requirements,
            AVG(helpfullness) as avg_helpfullness,
            AVG(preparedness) as avg_preparedness,
            AVG(presentation) as avg_presentation
        FROM professor_ratings
        WHERE ratedId = :ratedId';

        $statement = $this->db->prepare($sql);
        $statement->bindParam(':ratedId', $ratedId);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        return [
            'avg_requirements' => $row['avg_requirements'] ?? 0,
            'avg_helpfullness' => $row['avg_helpfullness'] ?? 0,
            'avg_preparedness' => $row['avg_preparedness'] ?? 0,
            'avg_presentation' => $row['avg_presentation'] ?? 0,
        ];
    }

    public function getRatingById(int $id): ?ProfessorRating
    {
        $statement = $this->db->prepare('SELECT * FROM professor_ratings WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row) {
            return new ProfessorRating(
                $row['id'],
                $row['authorId'],
                $row['ratedId'],
                $row['text'],
                $row['requirements'],
                $row['helpfullness'],
                $row['preparedness'],
                $row['presentation']
            );
        } else {
            return null;
        }
    }

    public function createRating(ProfessorRating $rating): ?ProfessorRating
    {
        $statement = $this->db->prepare('INSERT INTO professor_ratings (authorId, ratedId, text, requirements, helpfullness, preparedness, presentation) VALUES (:authorId, :ratedId, :text, :requirements, :helpfullness, :preparedness, :presentation)');
        $statement->bindParam(':authorId', $rating->authorId);
        $statement->bindParam(':ratedId', $rating->ratedId);
        $statement->bindParam(':text', $rating->text);
        $statement->bindParam(':requirements', $rating->requirements);
        $statement->bindParam(':helpfullness', $rating->helpfullness);
        $statement->bindParam(':preparedness', $rating->preparedness);
        $statement->bindParam(':presentation', $rating->presentation);

        if ($statement->execute()) {
            $rating->id = $this->db->lastInsertRowID();
            return $rating;
        } else {
            return null;
        }
    }

    public function getRatingByAuthorId(int $authorId): array
    {
        $sql = 'SELECT
        pr.*, 
        
        author.id AS author_id,
        author.neptunId AS author_neptunId,
        author.type AS author_type,
        author.password AS author_password,
        author.email AS author_email,
        author.name AS author_name,
        author.username AS author_username,
        author.imagePath AS author_imagePath,
        author.faculty AS author_faculty,
        author.major AS author_major,
        author.phoneNumber AS author_phoneNumber,
        author.is_admin AS author_is_admin,
        author.on_newsletter AS author_on_newsletter,
        
        rated.id AS rated_id,
        rated.neptunId AS rated_neptunId, 
        rated.type AS rated_type, 
        rated.password AS rated_password, 
        rated.email AS rated_email,
        rated.name AS rated_name,
        rated.username AS rated_username,
        rated.imagePath AS rated_imagePath,
        rated.faculty AS rated_faculty,
        rated.major AS rated_major,
        rated.phoneNumber AS rated_phoneNumber, 
        rated.is_admin AS rated_is_admin,
        rated.on_newsletter AS rated_on_newsletter

        FROM professor_ratings pr
        LEFT JOIN users AS author ON pr.authorId = author.id
        LEFT JOIN users AS rated ON pr.ratedId = rated.id
        WHERE pr.authorId = :authorId;';
        $statement = $this->db->prepare($sql);
        $statement->bindParam(':authorId', $authorId);
        $result = $statement->execute();
        $ratings = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $author = new User(
                $row['author_id'],
                $row['author_neptunId'],
                $row['author_type'],
                $row['author_password'],
                $row['author_email'],
                $row['author_name'],
                $row['author_is_admin'],
                $row['author_on_newsletter'],
                $row['author_username'],
                $row['author_imagePath'],
                $row['author_faculty'],
                $row['author_major'],
                $row['author_phoneNumber']
            );
            $rated = new User(
                $row['rated_id'],
                $row['rated_neptunId'],
                $row['rated_type'],
                $row['rated_password'],
                $row['rated_email'],
                $row['rated_name'],
                $row['rated_is_admin'],
                $row['rated_on_newsletter'],
                $row['rated_username'],
                $row['rated_imagePath'],
                $row['rated_faculty'],
                $row['rated_major'],
                $row['rated_phoneNumber']
            );
            $ratings[] = new ProfessorRating(
                $row['id'],
                $row['authorId'],
                $row['ratedId'],
                $row['text'],
                $row['requirements'],
                $row['helpfullness'],
                $row['preparedness'],
                $row['presentation'],
                $author,
                $rated
            );
        }
        return $ratings;
    }

    public function getRatingsByRatedId(int $ratedId): array
    {
        $sql = 'SELECT
        pr.*, 
        
        author.id AS author_id,
        author.neptunId AS author_neptunId,
        author.type AS author_type,
        author.password AS author_password, 
        author.email AS author_email, 
        author.name AS author_name, 
        author.username AS author_username, 
        author.imagePath AS author_imagePath, 
        author.faculty AS author_faculty, 
        author.major AS author_major, 
        author.phoneNumber AS author_phoneNumber,
        author.is_admin AS author_is_admin,
        author.on_newsletter AS author_on_newsletter,
        
        rated.id AS rated_id, 
        rated.neptunId AS rated_neptunId, 
        rated.type AS rated_type, 
        rated.password AS rated_password, 
        rated.email AS rated_email, 
        rated.name AS rated_name, 
        rated.username AS rated_username, 
        rated.imagePath AS rated_imagePath, 
        rated.faculty AS rated_faculty, 
        rated.major AS rated_major, 
        rated.phoneNumber AS rated_phoneNumber,
        rated.is_admin AS rated_is_admin,
        rated.on_newsletter AS rated_on_newsletter

        FROM professor_ratings pr
        LEFT JOIN users AS author ON pr.authorId = author.id
        LEFT JOIN users AS rated ON pr.ratedId = rated.id
        WHERE pr.ratedId = :ratedId';
        $statement = $this->db->prepare($sql);
        $statement->bindParam(':ratedId', $ratedId);
        $result = $statement->execute();
        $ratings = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $author = new User(
                $row['author_id'],
                $row['author_neptunId'],
                $row['author_type'],
                $row['author_password'],
                $row['author_email'],
                $row['author_name'],
                $row['author_is_admin'],
                $row['author_on_newsletter'],
                $row['author_username'],
                $row['author_imagePath'],
                $row['author_faculty'],
                $row['author_major'],
                $row['author_phoneNumber']
            );
            $rated = new User(
                $row['rated_id'],
                $row['rated_neptunId'],
                $row['rated_type'],
                $row['rated_password'],
                $row['rated_email'],
                $row['rated_name'],
                $row['rated_is_admin'],
                $row['rated_on_newsletter'],
                $row['rated_username'],
                $row['rated_imagePath'],
                $row['rated_faculty'],
                $row['rated_major'],
                $row['rated_phoneNumber']
            );
            $ratings[] = new ProfessorRating(
                $row['id'],
                $row['authorId'],
                $row['ratedId'],
                $row['text'],
                $row['requirements'],
                $row['helpfullness'],
                $row['preparedness'],
                $row['presentation'],
                $author,
                $rated
            );
        }
        return $ratings;
    }

    public function deleteRatingsByAuthorId(int $authorId): bool
    {
        $statement = $this->db->prepare('DELETE FROM professor_ratings WHERE authorId = :authorId');
        $statement->bindParam(':authorId', $authorId);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }

    public function getRatingByAuthorIdAndRatedId(int $authorId, int $ratedId): ?ProfessorRating
    {
        $statement = $this->db->prepare('SELECT * FROM professor_ratings WHERE authorId = :authorId AND ratedId = :ratedId');
        $statement->bindParam(':authorId', $authorId);
        $statement->bindParam(':ratedId', $ratedId);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row) {
            return new ProfessorRating(
                $row['id'],
                $row['authorId'],
                $row['ratedId'],
                $row['text'],
                $row['requirements'],
                $row['helpfullness'],
                $row['preparedness'],
                $row['presentation']
            );
        } else {
            return null;
        }
    }

    public function removeRatingById(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM professor_ratings WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }

    public function updateRating(ProfessorRating $rating): bool
    {
        $statement = $this->db->prepare('UPDATE professor_ratings SET authorId = :authorId, ratedId = :ratedId, text = :text, requirements = :requirements, helpfullness = :helpfullness, preparedness = :preparedness, presentation = :presentation WHERE id = :id');
        $statement->bindParam(':authorId', $rating->authorId);
        $statement->bindParam(':ratedId', $rating->ratedId);
        $statement->bindParam(':text', $rating->text);
        $statement->bindParam(':requirements', $rating->requirements);
        $statement->bindParam(':helpfullness', $rating->helpfullness);
        $statement->bindParam(':preparedness', $rating->preparedness);
        $statement->bindParam(':presentation', $rating->presentation);
        $statement->bindParam(':id', $rating->id);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }
}