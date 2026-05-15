<?php

class MembershipManager
{
    static $storageFile = __DIR__ . "/students_db.txt"; // تغيير اسم الملف والمغير

    static function saveAccount($name, $key, $email) // بدل register
    {
        $record = $name . "|" . $key . "|" . $email . "\n";

        file_put_contents(
            self::$storageFile,
            $record,
            FILE_APPEND
        );
    }

    static function verifyLogin($name, $key) 
    {
        if (file_exists(self::$storageFile)) {

            $allRecords = file(self::$storageFile);

            foreach ($allRecords as $record) {

                $currentStudent = explode("|", trim($record));

                if (
                    $currentStudent[0] == $name &&
                    $currentStudent[1] == $key
                ) {
                    return true;
                }
            }
        }
        return false;
    }
}