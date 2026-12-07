<?php 
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Form</title>
</head>
<body>

    <form action="../controllers/LoginController.php" method="post" novalidate>

        Username:
        <input type="text" name="username"
        value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>">

        Password:
        <input type="password" name="password"
        value="<?php echo htmlspecialchars($_SESSION['password'] ?? ''); ?>">

        <input type="submit" value="Login">

        <?php
            echo $_SESSION['globalErrMsg'] ?? "";
        ?>

    </form>

</body>
</html>