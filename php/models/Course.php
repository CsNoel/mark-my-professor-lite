<?php

namespace models;

require_once __DIR__ . "/CourseGroup.php";

class Course
{
    public ?int $id;
    public string $name;
    public int $groupId;
    public string $description;

    public ?CourseGroup $group;

    public function __construct(
        ?int         $id,
        string       $name,
        int          $groupId,
        string       $description,
        ?CourseGroup $group
    )
    {
        $this->id = $id;
        $this->name = $name;
        $this->groupId = $groupId;
        $this->description = $description;
        $this->group = $group;
    }
}