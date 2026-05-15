<?php

require_once __DIR__ . "/Member.php";

class Student extends Member
{
    protected $studentEmail;

    function __construct($fullName, $secretKey, $studentEmail)
    {
        parent::__construct($fullName, $secretKey);
        $this->studentEmail = $studentEmail;
    }

    function getStudentEmail()
    {
        return $this->studentEmail;
    }

    function showDetails()
    {
        parent::showDetails();
        echo "Email : " . $this->studentEmail . "<br>";
    }
}