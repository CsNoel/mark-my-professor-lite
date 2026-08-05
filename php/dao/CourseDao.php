<?php

namespace dao;

require_once __DIR__ . "/../../PathHelper.php";
require_once __DIR__ . "/../models/Course.php";
require_once __DIR__ . "/CourseGroupDao.php";

use models\Course;
use PathHelper;
use SQLite3;

class CourseDao
{
    private static ?CourseDao $instance = null;
    private SQLite3 $db;
    private string $dbPath;

    private function __construct(string $dbPath)
    {
        $path = PathHelper::$ROOT_PATH . $dbPath;
        $this->db = new SQLite3($path);
        $this->dbPath = $dbPath;
    }

    public function createCourse(Course $course): ?Course
    {
        $statement = $this->db->prepare('INSERT INTO course (name, groupId, description) VALUES (:name, :groupId, :description)');
        $statement->bindParam(':name', $course->name);
        $statement->bindParam(':groupId', $course->groupId);
        $statement->bindParam(':description', $course->description);

        if ($statement->execute()) {
            $course->id = $this->db->lastInsertRowID();
            return $course;
        } else {
            return null;
        }
    }

    public function getCourseById(int $id, bool $include = false): ?Course
    {
        $statement = $this->db->prepare('SELECT * FROM course WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row) {
            $group = $include ? CourseGroupDao::getInstance($this->dbPath)->getCourseGroupById($row['groupId']) : null;
            return new Course(
                $row['id'],
                $row['name'],
                $row['groupId'],
                $row['description'],
                $group
            );
        } else {
            return null;
        }
    }

    public static function getInstance(string $dbPath): CourseDao
    {
        if (self::$instance === null) {
            self::$instance = new self($dbPath);
        }
        return self::$instance;
    }

    public function getAllCourses(bool $include = false): array
    {
        $result = $this->db->query('SELECT * FROM course');
        $courses = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $group = $include ? CourseGroupDao::getInstance($this->dbPath)->getCourseGroupById($row['groupId']) : null;
            $courses[] = new Course(
                $row['id'],
                $row['name'],
                $row['groupId'],
                $row['description'],
                $group
            );
        }
        return $courses;
    }

    public function getCoursesByGroupId(bool $include = false): array
    {
        $result = $this->db->query('SELECT course.*, course_group.name as groupName FROM course JOIN course_group ON course.groupId = course_group.id');
        $courses = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $group = $include ? CourseGroupDao::getInstance($this->dbPath)->getCourseGroupById($row['groupId']) : null;
            $courses[$row['groupName']][] = new Course(
                $row['id'],
                $row['name'],
                $row['groupId'],
                $row['description'],
                $group
            );
        }
        return $courses;
    }

    public function removeCourseById(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM course WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }

    public function updateCourseById(Course $course): bool
    {
        $statement = $this->db->prepare('UPDATE course SET name = :name, groupId = :groupId, description = :description WHERE id = :id');
        $statement->bindParam(':name', $course->name);
        $statement->bindParam(':groupId', $course->groupId);
        $statement->bindParam(':description', $course->description);
        $statement->bindParam(':id', $course->id);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }
}