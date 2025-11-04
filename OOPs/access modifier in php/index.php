<?php
    class Employee {

    var $name = "Azan";

    function showName() {
        echo $this->name;
    }
}

    $azan = new Employee();
    echo $azan->name;
?>