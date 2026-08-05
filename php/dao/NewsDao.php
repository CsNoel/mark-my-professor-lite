<?php

namespace dao;

use DateTime;
use SQLite3;
use models\News;

class NewsDao
{
    private static ?NewsDao $instance = null;
    private SQLite3 $db;

    private function __construct(string $dbPath)
    {
        $this->db = new SQLite3($dbPath);
    }

    public static function getInstance(string $dbPath): NewsDao
    {
        if (self::$instance === null) {
            self::$instance = new self($dbPath);
        }
        return self::$instance;
    }

    public function createNews(News $news): ?News
    {
        $createdAtTimestamp = $news->createdAt->getTimestamp();
        $statement = $this->db->prepare('INSERT INTO news (text, created_at) VALUES (:text, :createdAt)');
        $statement->bindParam(':text', $news->text);
        $statement->bindParam(':createdAt', $createdAtTimestamp);

        if ($statement->execute()) {
            $news->id = $this->db->lastInsertRowID();
            return $news;
        } else {
            return null;
        }
    }

    public function deleteNewsById(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM news WHERE id = :id');
        $statement->bindParam(':id', $id);
        $result = $statement->execute();

        return $result !== false && $this->db->changes() > 0;
    }

    public function getAllNews(): array
    {
        $result = $this->db->query('SELECT * FROM news ORDER BY created_at DESC');
        $newsList = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $newsList[] = new News(
                $row['id'],
                $row['text'],
                (new DateTime)->setTimestamp($row['created_at'])
            );
        }
        return $newsList;
    }
}