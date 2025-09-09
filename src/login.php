<?php
    session_start();

    if (isset($_SESSION["user_id"]))
    {
        header("Location: /account.php");
        exit;
    }

    require_once "./components/header.php";
?>

<html>
    <body class="container">
        <div class="container-center">
            <div class="login-cntr">
                <h1 style="margin-bottom: 35px">Login:</h1>
                <form action="routes/auth.php?action=login" method="POST">
                    <input class="input-main" type="text" name="login" placeholder="Login" required>
                    <br>
                    <input class="input-main" type="password" name="password" placeholder="Password" required>
                    <button class="main-btn" type="submit">Login</button>
                </form>
                <!-- Вот где ставится ошибка сессии из routes/auth.php 38 ряд -->
                <?php
                    if (isset($_SESSION["error_message"]))
                    {
                        echo "<p style=\"color: red; margin-top: 15px;\">{$_SESSION['error_message']}</p>";
                        unset($_SESSION["error_message"]);
                    }
                ?>
               <div style="margin-top: 25px; width: 100%; display: flex; flex-direction: column; gap: 15px;">
                 <a style="color: black;" href="register.php">Don't have an account? <span style="color: #ED1C24">Register</span></a>
                <a style="color: #ED1C24;" href="forgot-password.php">Forgot password?</a>
               </div>
            </div>
        </div>
    </body>
</html>