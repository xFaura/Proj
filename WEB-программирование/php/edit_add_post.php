<?php
    $mysql = new mysqli('127.0.0.1', 'root', 'Adidas21', 'web');
    if (isset($_POST['topic'])) {
        $topic = $_POST['topic'];
    }
    if (isset($_FILES['file']['name'])) {
        $img = "../assets/".$_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], $img);
    }
    if (isset($_POST['textarea'])) {
        $textarea = $_POST['textarea'];
    }
    $mysql->query("INSERT INTO `post` (`topic`, `description`, `date`, `URL`) VALUES ('$topic', '$textarea', CURDATE(), '$img')");
    $mysql->close();
    header("Location: ../articles.php");
?>