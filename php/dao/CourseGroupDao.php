<?php

namespace dao;

require_once __DIR__ . "/../../PathHelper.php";

use models\CourseGroup;
use PathHelper;
use SQLite3;

class CourseGroupDao
{
    private static ?CourseGroupDao $instance = null;
    private SQLite3 $db;

    private function __construct(string $dbPath)
    {
        $path = PathHelper::$ROOT_PATH . $dbPath;
        $this->db = new SQLite3($path);
    }

    public static function getInstance(string $dbPath): CourseGroupDao
    {
        if (self::$instance === null) {
            self::$instance = new self($dbPath);
        }
        return self::$instance;
    }

    public function getCourseGroupById(int $id): ?CourseGroup
    {
        $statement = $this->db->prepare('SELECT * FROM course_group WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row) {
            return new CourseGroup(
                $row['id'],
                $row['name']
            );
        } else {
            return null;
        }
    }

    public function addCourseGroup(CourseGroup $courseGroup): ?CourseGroup
    {
        $statement = $this->db->prepare('INSERT INTO course_group (name) VALUES (:name)');
        $statement->bindParam(':name', $courseGroup->name);

        if ($statement->execute()) {
            $courseGroup->id = $this->db->lastInsertRowID();
            return $courseGroup;
        } else {
            return null;
        }
    }

    public function removeCourseGroupById(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM course_group WHERE id = :id');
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