<?php

session_start();

if(isset($_SESSION["user_id"]))
{
    header("Location: /account.php");
    exit;
}

require_once "./components/header.php"
?>

<html>
    <body class="container">
        <div class="container-center">
            <div class="login-cntr">
                <h1 style="margin-bottom: 35px">Register</h1>

                    <form action="routes/auth.php?action=register" method="POST">
                        <input type="text" name="login" placeholder="Login" class="input-main" required> <br>
                        <input type="email" name="email" placeholder="Email" class="input-main" required> <br>
                        <input type="password" name="password" placeholder="Password" class="input-main" required> <br>
                        <input type="password" name="confirm_password" placeholder="Confirm password" class="input-main" required>
                        <button class="main-btn" type="submit">Register</button>
                    </form>

                    <?php
                        // Если сообщение существует, мы его показываем пользователю, например:
                        if (isset($_SESSION["success_message"]))
                        {
                            echo "<p style=\"color: green; margin-top: 15px;\">{$_SESSION['success_message']}</p>";
                            // После показа — сразу удаляем, чтобы оно больше не повторялось при следующих загрузках страницы.
                            unset($_SESSION["success_message"]);
                        }

                        if (isset($_SESSION['error_message']))
                        {
                            echo "<p style=\"color: кув; margin-top: 15px;\">{$_SESSION['error_message']}</p>";
                            unset($_SESSION["error_message"]);
                        }
                    ?>
                     <div style="margin-top: 25px; width: 100%; display: flex; flex-direction: column; gap: 15px;">
                        <a style="color: black;" href="login.php">Already have an account? <span style="color: #ED1C24">Login</span></a>
                    </div>
            </div>
        </div>
    </body>
</html>