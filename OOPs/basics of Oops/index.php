<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to OOPs</title>
</head>
<body>
    <?php
    class Player {
        public $name;
        public $speed = 5;
        public $running = false;

        function set_name($name) {
            $this->name = $name;
        }

        function get_name() {
            return $this->name;
        }

        function startRun() {
            $this->running = true;
            echo $this->name . " started running.<br>";
        }

        function stopRun() {
            $this->running = false;
            echo $this->name . " stopped running.<br>";
        }
    }

    echo "Let's understand OOPs using GTA Vice City<br><br>";

    $player1 = new Player();
    $player1->set_name("Azan");
    echo "Player 1: " . $player1->get_name() . "<br>";
    echo "Speed: " . $player1->speed . "<br>";

    echo "<br>";

    $player2 = new Player();
    $player2->set_name("Ali");
    echo "Player 2: " . $player2->get_name() . "<br>";
    echo "Speed: " . $player2->speed . "<br>";

    echo "<br>";

    $player3 = new Player();
    $player3->set_name("Atif");
    echo "Player 3: " . $player3->get_name() . "<br>";
    echo "Speed: " . $player3->speed . "<br>";
    ?>
</body>
</html>
