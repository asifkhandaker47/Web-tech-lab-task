
<?php 

require "../models/User.php";

session_start();

$_SESSION['usernameErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $username = htmlspecialchars($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $_SESSION['username'] = $username;
    $_SESSION['password'] = $password;

    if (empty($username) or empty($password)) {

        $_SESSION['globalErrMsg'] = "Please fill up the username properly";
        header("Location: LoginIndexController.php");
        exit();

    }
    else {

        $isValidUser = creadentialsMatch($username, $password);

        if ($isValidUser) {

            unset($_SESSION['password']);

            header("Location: ../views/dashboard.php");
            exit();

        }
        else {

            $_SESSION['globalErrMsg'] = "Username or password does not match";
            header("Location: LoginIndexController.php");
            exit();

        }
    }
}
else {

    $_SESSION['globalErrMsg'] = "Something went wrong";
    header("Location: LoginIndexController.php");
    exit();

}
?>
