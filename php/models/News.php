<?php

namespace models;

use DateTime;

class News
{
    public ?int $id;
    public string $text;
    public DateTime $createdAt;

    public function __construct(?int $id, string $text, DateTime $createdAt)
    {
        $this->id = $id;
        $this->text = $text;
        $this->createdAt = $createdAt;
    }
}