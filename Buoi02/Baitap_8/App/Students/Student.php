<?php

namespace app\students;

class student extends person
{
    public $studentID;

    public function __construct($name, $age, $studentID)
    {
        parent::__construct($name, $age);
        $this->studentID = $studentID;
    }

    public function display()
    {
        parent::display();
        echo "Mã sinh viên: $this->studentID <br>";
    }
}

?>