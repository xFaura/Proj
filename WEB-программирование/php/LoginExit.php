<div style="margin: 0px 0px -40px 32px; color: rgba(255, 0, 0, 0.832);">
                <span class="letter">П</span>
                <span class="letter">О</span>
                <span class="letter">Т</span>
                <span class="letter">Е</span>
                <span class="letter">Р</span>
                <span class="letter">Я</span>
                <span class="letter">Н</span>
                <span class="letter">Н</span>
                <span class="letter">Ы</span>
                <span class="letter">Й</span>
</div>
<?php if (isset($_COOKIE['user'])) { ?>
    <div id="auth">
        <a href="../php/Exit.php">Exit</a>
    </div>
<?php } else { ?>
    <div id="auth">
        <a href="../auth.php">Login</a>
    </div>
<?php } ?>