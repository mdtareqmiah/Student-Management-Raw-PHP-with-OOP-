<?php
    class student{
        public int $id;
        public string $name;
        public string $dept;
        public int $semester;
        public float $cgpa;

        public function __constructor(int $id, string $name, string $dept, int $semester, float $cgpa){
            $this->id = $id;
            $this->name = $name;
            $this->dept = $dept;
            $this->semester = $semester;
            $this->cgpa = $cgpa;

        }

        public function showinfo():void{
            echo "ID : {$this->id}\n";
            echo "Name : {$this->name}\n";
            echo "Department : {$this->dept}\n";
            echo "Semester : {$this->semester}\n";
            echo "CGPA : ".number_format($this->cgpa,2)."\n";
        }
    }