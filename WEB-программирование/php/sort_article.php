<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
<?php
    $mysql = new mysqli('127.0.0.1', 'root', 'Adidas21', 'web');
    $limit = 2;
    $page = isset($_GET["page"]) ? $_GET["page"] : 1;
    $offset = $limit * ($page - 1);
    $result = $mysql->query("SELECT * FROM `post` LIMIT $limit OFFSET $offset");
    $all = $mysql->query("SELECT * FROM `post`");
    $count_post = $all->num_rows;
    if ($count_post == 0) {
        $count_post = 1;
    }
    $db_pages = ceil($count_post / $limit);
    if (isset($_COOKIE['user'])) {
        $email = $_COOKIE['user'];
        $result_user = $mysql->query("SELECT * FROM `user` WHERE `email` = '$email'");
        $user = $result_user->fetch_assoc();
        $type_id = $user['type_id'];
    }
    $stop = 0;  
?>

<div>
    <p style="font-family: Paint Peel Cyr; color:white; font-size: 32px; margin-left: 26px;">Посты</p>
    <div id="sort">
        <form method="post" action="#">
            <select name="ud" id="up-down">
                <option value="up">по-возрастанию</option>
                <option value="down">по-убыванию</option>
            </select>
            <input style="font-family: Arial; color: black; font-size: 16px; border-radius: 2px" type="submit" value="Сортировать">
        </form>
    </div>
</div>

<div>
    <?php if (isset($_COOKIE['user']) && $type_id == 2) { ?>
        <a href="../edit_add.php" id="edit_add"><i style="color: red" class="fa fa-plus" aria-hidden="true"></i></a>
    <?php } ?>
</div>

<?php
    for ($i = 1 + $offset; $i <= $limit + $offset; $i++) {
        if ($i > $count_post) break; 
        foreach ($result as $res) { 
            if ($stop == $limit)  break; ?>
                <div id="article">
                    <img src="<?= $res['URL'] ?>" width="150px" height="153px">
                    <div id="text">
                        <?=$res['topic']?>
                    </div>
                    <div id="read">
                        <div>
                            <?php if (isset($_COOKIE['user']) && $type_id == 2) { ?>
                                <a href="../edit.php?eid=<?=$res['post_id']?>" id="edit"><i style="color: red" class='fa fa-edit'></i></a>
                                <form name="del" method="post" action="../php/edit_del_post.php?did=<?=$res['post_id']?>">
                                    <input id="edit_del" type="submit" value="Удалить">
                                </form>
                            <?php } ?>
                        </div>
                        <div id="date"><?= $res['date']?></div>
                        <button id="button"><a action="aricles/post_exmaple.php" href="articles/post_exmaple.php?id=<?=$res['post_id']?>">Читать</a></button>
                    </div>
                </div>
            <?php $stop += 1; 
        }
    }
?>

<div style="text-align: center">
    <a id="navigation" href="http://localhost/articles.php?page=1"><span id="arrow_main"><<</span></a>              
    <?php if ($page == 1) { ?>
        <a id="navigation"><span id="arrow_block"><</span></a>
    <?php } else { ?>
        <a id="navigation" style="color: white" href="http://localhost/articles.php?page=<?=$page - 1?>"><span id="arrow_num"><</span></a>
    <?php } ?>
    <a id="navigation"><span id="arrow_num"><?=$page?></span></a>
    <?php if ($page == $db_pages) { ?>
        <a id="navigation"><span id="arrow_block">></span></a>
    <?php } else { ?>
        <a id="navigation" style="color: white" href="http://localhost/articles.php?page=<?=$page + 1?>"><span id="arrow_num">></span></a>
    <?php } ?>
    <a id="navigation" href="http://localhost/articles.php?page=<?=$db_pages?>"><span id="arrow_main">>></span></a>
</div>

<?php $mysql->close(); ?>