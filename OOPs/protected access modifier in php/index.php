<?php
    class Employee{
        public $name;
        public $salary;
        // public $lang;

        public function __construct($name, $salary,){
            $this->name = $name;
            $this->salary = $salary;
            // $this->lang = $lang;
            $this->describe();

        }
        private function describe(){
            echo"Name of the programmer $this->name <br>";
            echo"salary of the programmer $this->salary <br>";
            // echo"language of the programmer $this->lang <br>";
        }
    }

    class Programmer extends Employee{
        public $lang = "PHP";
        public function __construct($name, $salary, $lang){
        $this->name = $name;
        $this->salary = $salary;
        $this->lang = $lang;
        $this->describe();
        }
    }

    $azan = new Employee("Azan",58334535, );
    $atif = new Employee("Atif",10000000, "PHP" );
    // $azan->describe();
?>