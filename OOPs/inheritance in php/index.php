<?php
class Employee {
    public $name = "Azan";
    private $salary = 1000000;
    private $grade = 3;

    function setSalary($salary) {
        $this->salary = $salary;
    }

    function getSalary() {
        echo "The salary of this employee is $this->salary<br>";
    }

    function showName() {
        echo "The name of this employee is $this->name<br>";
    }
}

class Programmer extends Employee {
    private $language = "PHP";

    function changeLanguage($lang) {
        $this->language = $lang;
        echo "Language changed to $this->language<br>";
    }
}

// Creating Employee objects
$azan = new Employee();
$azan->name = "Azan";
$azan->setSalary(5000000);
$azan->getSalary();
$azan->showName();

$ali = new Employee();
$ali->name = "Ali";
$ali->setSalary(1000);
$ali->getSalary();
$ali->showName();

// Creating Programmer object
$miah = new Programmer();
$miah->name = "Miah";
$miah->getSalary();
$miah->changeLanguage("Python");
$miah->showName();
?>
