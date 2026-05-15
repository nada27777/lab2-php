<?php

class Member
{
    protected $fullName;
    protected $secretKey; 

    function __construct($fullName, $secretKey)
    {
        $this->fullName = $fullName;
        $this->secretKey = $secretKey;
    }

    function getFullName()
    {
        return $this->fullName;
    }

    function getSecretKey()
    {
        return $this->secretKey;
    }

    function showDetails() 
    {
        echo "Name : " . $this->fullName . "<br>";
        echo "Key : " . $this->secretKey . "<br>";
    }
}