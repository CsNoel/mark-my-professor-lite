<?php

namespace models;

class CourseRating
{
    public ?int $id;
    public int $courseId;
    public ?int $authorId;
    public int $rating;

    public function __construct(
        ?int $id,
        int  $courseId,
        ?int $authorId,
        int  $rating
    )
    {
        $this->id = $id;
        $this->courseId = $courseId;
        $this->authorId = $authorId;
        $this->rating = $rating;
    }
}