<?php

namespace utils;

class EnvReader
{
    public static string $ENV_PATH = "../../../.env";

    private static ?EnvReader $instance = null;
    private string $envFilePath;

    private function __construct($envFilePath)
    {
        $this->envFilePath = $envFilePath;
    }

    public static function getInstance(string $envFilePath): EnvReader
    {
        if (self::$instance === null) {
            self::$instance = new self($envFilePath);
        }
        return self::$instance;
    }

    public function getString($key): ?string
    {
        $value = $this->getValue($key);
        return $value !== null ? trim($value, '"\'') : null;
    }

    public function getValue($key)
    {
        $envContent = file_get_contents(__DIR__ . $this->envFilePath);
        $lines = explode("\n", $envContent);

        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line) && strpos($line, '=') !== false) {
                list($envKey, $envValue) = explode('=', $line, 2);
                if ($envKey === $key) {
                    return $envValue;
                }
            }
        }

        return null; // Return null if key not found
    }

    public function getInt($key): ?int
    {
        $value = $this->getValue($key);
        return $value !== null ? intval($value) : null;
    }
}
