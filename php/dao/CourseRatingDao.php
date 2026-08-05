<?php

namespace dao;

require_once __DIR__ . "/../../PathHelper.php";
require_once __DIR__ . "/../models/CourseRating.php";

use models\CourseRating;
use PathHelper;
use SQLite3;

class CourseRatingDao
{
    private static ?CourseRatingDao $instance = null;
    private SQLite3 $db;
    private string $dbPath;
    

    private function __construct(string $dbPath)
    {
        $path = PathHelper::$ROOT_PATH . $dbPath;
        $this->db = new SQLite3($path);
        $this->dbPath = $dbPath;
    }

    public static function getInstance(string $dbPath): CourseRatingDao
    {
        if (self::$instance === null) {
            self::$instance = new self($dbPath);
        }
        return self::$instance;
    }

    public function getRatingById(int $id): ?CourseRating
    {
        $statement = $this->db->prepare('SELECT * FROM course_rating WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row) {
            return new CourseRating(
                $row['id'],
                $row['courseId'],
                $row['authorId'],
                $row['rating']
            );
        } else {
            return null;
        }
    }

    public function getRatingsByAuthorId(int $authorId): array
    {
        $statement = $this->db->prepare('SELECT * FROM course_rating WHERE authorId = :authorId');
        $statement->bindParam(':authorId', $authorId);
        $result = $statement->execute();
        $ratings = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $ratings[] = new CourseRating(
                $row['id'],
                $row['courseId'],
                $row['authorId'],
                $row['rating']
            );
        }
        return $ratings;
    }

    public function deleteRatingsByAuthorId(int $authorId): bool
    {
        $statement = $this->db->prepare('DELETE FROM course_rating WHERE authorId = :authorId');
        $statement->bindParam(':authorId', $authorId);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }

    public function getRatingsByCourseId(int $courseId): array
    {
        $statement = $this->db->prepare('SELECT * FROM course_rating WHERE courseId = :courseId');
        $statement->bindParam(':courseId', $courseId);
        $result = $statement->execute();
        $ratings = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $ratings[] = new CourseRating(
                $row['id'],
                $row['courseId'],
                $row['authorId'],
                $row['rating']
            );
        }
        return $ratings;
    }

    public function removeRatingById(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM course_rating WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }

    public function updateRating(CourseRating $rating): bool
    {
        $statement = $this->db->prepare('UPDATE course_rating SET courseId = :courseId, authorId = :authorId, rating = :rating WHERE id = :id');
        $statement->bindParam(':courseId', $rating->courseId);
        $statement->bindParam(':authorId', $rating->authorId);
        $statement->bindParam(':rating', $rating->rating);
        $statement->bindParam(':id', $rating->id);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }

    public function createRating(CourseRating $rating): ?CourseRating
    {
        $statement = $this->db->prepare('INSERT INTO course_rating (courseId, authorId, rating) VALUES (:courseId, :authorId, :rating)');
        $statement->bindParam(':courseId', $rating->courseId);
        $statement->bindParam(':authorId', $rating->authorId);
        $statement->bindParam(':rating', $rating->rating);

        if ($statement->execute()) {
            $rating->id = $this->db->lastInsertRowID();
            return $rating;
        } else {
            return null;
        }
    }

    public function getAverageRatingByCourseId(int $courseId): float
    {
        $sql = 'SELECT AVG(rating) as avg_rating FROM course_rating WHERE courseId = :courseId';

        $statement = $this->db->prepare($sql);
        $statement->bindParam(':courseId', $courseId);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        return $row['avg_rating'] ?? 0;
    }

    public function getRating(int $courseId, int $authorId): ?CourseRating
    {
        $statement = $this->db->prepare('SELECT * FROM course_rating WHERE courseId = :courseId AND authorId = :authorId');
        $statement->bindParam(':courseId', $courseId);
        $statement->bindParam(':authorId', $authorId);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row) {
            return new CourseRating(
                $row['id'],
                $row['courseId'],
                $row['authorId'],
                $row['rating']
            );
        } else {
            return null;
        }
    }
}