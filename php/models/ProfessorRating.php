<?php

namespace models;

class ProfessorRating
{
    public ?int $id;
    public ?int $authorId;
    public ?int $ratedId;
    public string $text;
    public int $requirements;
    public int $helpfullness;
    public int $preparedness;
    public int $presentation;

    public ?User $author;
    public ?User $rated;

    public function __construct(
        ?int   $id,
        ?int   $authorId,
        ?int   $ratedId,
        string $text,
        int    $requirements,
        int    $helpfullness,
        int    $preparedness,
        int    $presentation,
        ?User  $author = null,
        ?User  $rated = null
    )
    {
        $this->id = $id;
        $this->authorId = $authorId;
        $this->ratedId = $ratedId;
        $this->text = $text;
        $this->requirements = $requirements;
        $this->helpfullness = $helpfullness;
        $this->preparedness = $preparedness;
        $this->presentation = $presentation;
        $this->author = $author;
        $this->rated = $rated;
    }
}