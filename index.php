<?php
require_once 'student.php';
require_once 'studentManager.php';

function input(string $inp){
    echo $inp;
    $value=trim(fgets(STDIN));

    if($value===' '){
        return null;
    }
    return $value;
}

$manager = new studentmanager();

while(true){
    echo "--Student Manager System--";
    echo "1. Add Student \n 2. Show Student\n 3. Search Student\n";
    echo "8. Exit\n";

    $val = trim(input("Choose an option: "));
    switch($val){
        case '1':
            $id = input("Enter id: ");
            $name = input("Enter name: ");
            $dept = input("Enter department: ");
            $semester = input("Enter semester: ");
            $cgpa = input("Enter CGPA: ");

            $stu = new student($id, $name, $dept, $semester, $cgpa);
            $manager->addstu($stu);
            echo "Student added successfully.\n";
            break;
    }
}