<?php

namespace App\Models;

class Job
{
    public static function all() {
        return [
            ["title" => "Frontend", "salary" => "$1000"],
            ["title" => "Backend", "salary" => "$2000"]
        ];
    }
}
