<?php
    $mysql = new mysqli('127.0.0.1', 'root', 'Adidas21', 'web');
    $id_post = $_GET['eid'];
    $select = ($mysql->query("SELECT * FROM `post` WHERE `post_id` = '$id_post'"))->fetch_assoc();
    if (isset($_POST['topic'])) {
        $topic = $_POST['topic'];
    }
    if (isset($_FILES['file']['name'])) {
        $img = "../assets/".$_FILES['file']['name'];
        move_uploaded_file($_FILES["file"]["tmp_name"], $img);
    }
    if (isset($_POST['textarea'])) {
        $textarea = $_POST['textarea'];
    }
    $mysql->query("UPDATE `post` SET `topic` = '$topic', `description` = '$textarea', `date` = CURDATE(), `URL` = '$img', `description` = '$textarea' WHERE `post_id` = '$id_post'");
    $mysql->close();
    header("Location: ../articles.php");
?>