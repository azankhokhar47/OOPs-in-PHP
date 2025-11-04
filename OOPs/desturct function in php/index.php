<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destructer</title>
</head>

<body>
    <?php

    class Employee{

        public $name;
        public $salary;

        function __construct($name, $salary) {
            $this->name = $name;
            $this->salary = $salary;
        }
        function __destruct(){
            echo"Im distructing $this->name <br>";
        }
    }
        $azan =new Employee("Azan", 1000000);
        $ali =new Employee("Ali", 324000);
        $atif =new Employee("Atif", 540000);

        echo"The salley of azan is $azan->salary <br>";
        echo"The salley of ali is $ali->salary <br>";
        echo"The salley of atif is $atif->salary<br>";
    ?>
</body>

</html>