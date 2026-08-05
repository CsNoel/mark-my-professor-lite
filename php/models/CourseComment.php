<?php

namespace models;

class CourseComment
{
    public ?int $id;
    public int $courseId;
    public ?int $authorId;
    public string $text;
    public ?string $image_path;

    public function __construct(
        ?int   $id,
        int    $courseId,
        ?int   $authorId,
        string $text,
        ?string $image_path
    )
    {
        $this->id = $id;
        $this->courseId = $courseId;
        $this->authorId = $authorId;
        $this->text = $text;
        $this->image_path = $image_path;
    }
}