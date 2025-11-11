<?php
    $mysql = new mysqli('127.0.0.1', 'root', 'Adidas21', 'web');
    $id = $_GET['id'];
    if (isset($_COOKIE['user'])) {
        $email = $_COOKIE['user'];
        $result_post = $mysql->query("SELECT * FROM `post` WHERE `post_id` = '$id'");
        $result_user = $mysql->query("SELECT * FROM `user` WHERE `email` = '$email'");
        $post = $result_post->fetch_assoc();
        $post_id = $post['post_id'];
        $user = $result_user->fetch_assoc();
        $user_id = $user['user_id'];
        $count_p = ($mysql->query("SELECT COUNT(*) FROM `like` WHERE `user_id` = '$user_id' AND `post_id` = '$post_id'"))->fetch_assoc();
        $count_post = $count_p['COUNT(*)'];
        function modify_like($em, $msql, $u_id, $us, $p_id) {
            $count_p = ($msql->query("SELECT COUNT(*) FROM `like` WHERE `user_id` = '$u_id' AND `post_id` = '$p_id'"))->fetch_assoc();
            if (isset($_POST['like']) && $us['email'] == $em && $count_p['COUNT(*)'] == 0) {
                $req_like = $msql->query("INSERT INTO `like` (`user_id`, `post_id`, `estimation`) 
                    VALUES ('$u_id', '$p_id', 1)");
                return 1;
            }
            if (isset($_POST['like']) && $count_p['COUNT(*)'] > 0) {
                $del = $msql->query("DELETE FROM `like` WHERE `post_id` = '$p_id'");
                unset($_POST['like']);
                return 0;
            }
        } 
        $count_post = modify_like($email, $mysql, $user_id, $user, $post_id);
        $count_like = ($mysql->query("SELECT COUNT(*) FROM `like` WHERE `post_id` = '$post_id'"))->fetch_assoc();
    }
?>

<form method="post" action="#">
    <?php if (isset($_COOKIE['user']) && $count_post == 0) { ?>
        <input name="like" id="like" type="submit" value="Лайк <?php print_r($count_like['COUNT(*)']) ?>">
    <?php } if (isset($_COOKIE['user']) && $count_post > 0) { ?>
        <input name="like" id="like" style="background-color: rgb(137, 94, 94)" type="submit" value="Лайк <?php print_r($count_like['COUNT(*)']) ?>">
    <?php } ?>
</form>

<?php
    $mysql->close();
?>