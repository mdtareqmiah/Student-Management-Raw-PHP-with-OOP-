<?php
require_once 'student.php';
class studentmanager{
    private array $students=[];

    public function addstu(student $stu): void{
        $this->students[] = $stu;

    }

    public function showstu():void{
        if(empty($this->students)){
            echo "No Students found.\n";
            return;
        }

        foreach($this->students as $stuu){
            $stuu->showstu();
            echo "---------------------\n";
        }
    }

    public function searchstu(int $id): ?student{
        foreach($this->students as $stuu){
            if($stuu->id==$id){
                return $stuu;
            }
        }
        return null;
    }
}