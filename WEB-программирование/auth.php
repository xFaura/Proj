<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" type="text/css" href="base.css"/>
        <link rel="stylesheet" type="text/css" href="auth.css"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <title>LOST MINI-BLOG</title> 
        
    </head>
    <body id="background">
        <div id="header">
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
        </div> 
        <div>
            <form class="login-form" action="php/authdb.php" method="post"><br/>  
                <input type="email" pattern="[a-z]{1}[a-z0-9]+@[a-z]+.[a-z]{1,3}"  
                oninvalid="setCustomValidity('Пожалуйста, введите корректный адрес электронной почты. Указанный формат: user12@example.com')" 
                class="login-username" required="true" placeholder="Email*" name="email"/>
                
                <input type="password" minlength="8" maxlength="16" class="login-password" required="true" placeholder="Password*" name="password"/>
                <input type="submit" name="Login" value="Login" class="login-submit"/>
                <span class="brdr"><a href="reg.php" style="text-decoration: none; color: rgba(255, 0, 0, 0.832);">Зарегистрироваться</a></span>
              </form>
        </div>
    </body>
</html>