<?php
require_once '../inc/conn.php';
 if(!isset($_SESSION['user_id']))
{
        header( "location:login.php");
        exit();
}

if(isset($_POST['submit']) && isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "SELECT image FROM posts WHERE id=$id";
    $runQuery = mysqli_query($conn, $query);

    if(mysqli_num_rows($runQuery) == 1){
        $oldImage = mysqli_fetch_assoc($runQuery)['image'];

        $query = "DELETE FROM posts WHERE id = $id";
        $runQuery = mysqli_query($conn, $query);

        if($runQuery){
            if(!empty($oldImage)){
                unlink("../uploads/".$oldImage);
            }

            $_SESSION['success'] = "Post deleted successfully";
            header("location:../index.php");
            exit;
        } else {
            $_SESSION['errors'] = ["Error while deleting"];
            header("location:../index.php");
            exit;
        }  
    } else {
        header("location:../404.php");
        exit;
    }
} else {
    header("location:../404.php");
    exit;
}
