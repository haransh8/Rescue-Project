<?php

namespace App\Models;

class Role
{
    public static function where($key, $val = null)
    {
        return new static;
    }

    public function exists()
    {
        return true;
    }

    public static function create(array $attributes = [])
    {
        return new static;
    }

    public static function firstOrCreate(array $attributes = [], array $values = [])
    {
        return new static;
    }
}
