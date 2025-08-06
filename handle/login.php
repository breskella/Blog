<?php
require_once '../inc/conn.php';

if(isset($_SESSION['user_id'])){
    header("location:../index.php");
    exit();
}

if(isset($_POST['submit'])) {

    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));

    $errors = [];

    if(empty($email)){
        $errors[] = 'email is required';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = 'email must be valid';
    }

    if(empty($password)){
        $errors[] = 'password is required';
    } elseif(strlen($password) < 6){
        $errors[] = 'password must be more than 5';
    }

    if(empty($errors)){

        $query = "SELECT id, name, email, password FROM users WHERE email = '$email'";
        $runQuery = mysqli_query($conn, $query);

        if(mysqli_num_rows($runQuery) == 1){
            $user = mysqli_fetch_assoc($runQuery);
            $oldPassword = $user["password"];
            $user_id = $user["id"];
            $userName = $user["name"];

            $is_verify = password_verify($password, $oldPassword);

            if($is_verify){
                $_SESSION['user_id'] = $user_id;
                $_SESSION['success'] = "welcome $userName ";
                header("location:../index.php");
                exit;
            } else {
                $_SESSION['errors'] = ["credintals not correct"];
                header("location:../login.php");
                exit;
            }

        } else {
            $_SESSION['errors'] = ["credintals not correct"];
            header("location:../login.php");
            exit;
        }

    } else {
        $_SESSION['errors'] = $errors;
        header("location:../login.php");
        exit;
    }

} else {
    header("location:../login.php");
    exit;
}
