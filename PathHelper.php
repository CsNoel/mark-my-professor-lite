<?php

class PathHelper
{
    public static string $ROOT_PATH = __DIR__ . "\\";
    public static function getProjectRoot(): string {
        return substr(__DIR__, strlen($_SERVER['DOCUMENT_ROOT']));
    }
}