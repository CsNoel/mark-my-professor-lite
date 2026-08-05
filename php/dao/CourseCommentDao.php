<?php

namespace dao;

require_once __DIR__ . "/../../PathHelper.php";
require_once __DIR__ . "/../models/CourseComment.php";

use models\CourseComment;
use PathHelper;
use SQLite3;

class CourseCommentDao
{
    private static ?CourseCommentDao $instance = null;
    private SQLite3 $db;
    private string $dbPath;

    private function __construct(string $dbPath)
    {
        $path = PathHelper::$ROOT_PATH . $dbPath;
        $this->db = new SQLite3($path);
        $this->dbPath = $dbPath;
    }

    public static function getInstance(string $dbPath): CourseCommentDao
    {
        if (self::$instance === null) {
            self::$instance = new self($dbPath);
        }
        return self::$instance;
    }

    public function getCommentById(int $id): ?CourseComment
    {
        $statement = $this->db->prepare('SELECT * FROM course_comment WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row) {
            return new CourseComment(
                $row['id'],
                $row['courseId'],
                $row['authorId'],
                $row['text'],
                $row['image_path']
            );
        } else {
            return null;
        }
    }

    public function getCommentsByAuthorId(int $authorId): array
    {
        $statement = $this->db->prepare('SELECT * FROM course_comment WHERE authorId = :authorId');
        $statement->bindParam(':authorId', $authorId);
        $result = $statement->execute();
        $comments = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $comments[] = new CourseComment(
                $row['id'],
                $row['courseId'],
                $row['authorId'],
                $row['text'],
                $row['image_path']
            );
        }
        return $comments;
    }

    public function getCommentsByCourseId(int $courseId): array
    {
        $statement = $this->db->prepare('SELECT * FROM course_comment WHERE courseId = :courseId ORDER BY id DESC');
        $statement->bindParam(':courseId', $courseId);
        $result = $statement->execute();
        $comments = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $comments[] = new CourseComment(
                $row['id'],
                $row['courseId'],
                $row['authorId'],
                $row['text'],
                $row['image_path']
            );
        }
        return $comments;
    }

    public function removeCommentById(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM course_comment WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }

    public function deleteCommentsByAuthorId(int $authorId): bool
    {
        $statement = $this->db->prepare('DELETE FROM course_comment WHERE authorId = :authorId');
        $statement->bindParam(':authorId', $authorId);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }
    public function updateCommentById(CourseComment $comment): bool
    {
        $statement = $this->db->prepare('UPDATE course_comment SET courseId = :courseId, authorId = :authorId, text = :text, image_path = :image_path WHERE id = :id');
        $statement->bindParam(':courseId', $comment->courseId);
        $statement->bindParam(':authorId', $comment->authorId);
        $statement->bindParam(':text', $comment->text);
        $statement->bindParam(':id', $comment->id);
        $statement->bindParam(':image_path', $comment->image_path);
        $result = $statement->execute();

        if ($result === false) {
            // The SQL statement failed to execute
            return false;
        } else {
            return $this->db->changes() > 0;
        }
    }

    public function createComment(CourseComment $comment): ?CourseComment
    {
        $statement = $this->db->prepare('INSERT INTO course_comment (courseId, authorId, text, image_path) VALUES (:courseId, :authorId, :text, :image_path)');
        $statement->bindParam(':courseId', $comment->courseId);
        $statement->bindParam(':authorId', $comment->authorId);
        $statement->bindParam(':text', $comment->text);
        $statement->bindParam(':image_path', $comment->image_path);

        if ($statement->execute()) {
            $comment->id = $this->db->lastInsertRowID();
            return $comment;
        } else {
            return null;
        }
    }
}
