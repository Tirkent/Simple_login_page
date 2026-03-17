 <?php
    $name = $_POST['name'] ?? '';

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $conf_password = $_POST['conf_password'] ?? '';
    if (empty($password)) {
        header('Location: simple_login.php?error=You dont enter a password ');
        exit;
    } else {
        if (strlen($password) < 6) {
            header("Location: simple_login.php?error_short_password=The password must large from 6 characters. Please try anotother longer password!");
            exit;
        }
    }

    if (empty($conf_password)) {
        header("Location: simple_login.php?error=You must to confirm your password!");
        exit;
    } else {
        if ($conf_password != $password) {
            header("Location: simple_login.php?error_password_match=Password doesn't match with the confirm password. Please chek the your password and try again");
            exit;
        }
    }

    if (empty($email)) {
        header('Location: simple_login.php?error=You dont enter your email!');
        exit;
    }
    header('Location: simple_login.php?');
    exit;
    ?>