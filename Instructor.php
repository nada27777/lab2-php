<?php

require_once __DIR__ . "/Member.php";

class Instructor extends Member
{
    static function sayHello() 
    {
        echo "Welcome back, Professor!";
    }
}