<?php
    if (isset($_POST["mas"])) {
        $mas = preg_split("[,]", $_POST["mas"]);
        $sum = 0;
        for ($i = 0; $i < count($mas); $i++) {
            $sum += $mas[$i];
        }
        print_r($sum);
    }
?>