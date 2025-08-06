<?php
require_once '../inc/conn.php';

 if(!isset($_SESSION['user_id']))
{
        header( "location:login.php");

}
if(isset($_POST['submit']) && isset($_GET['id'])){
     $id = $_GET['id'];
     $query = "select image from posts where id=$id";
    $runQeury = mysqli_query($conn,$query);
    if(mysqli_num_rows($runQeury)==1){
        $oldImage = mysqli_fetch_assoc($runQeury)['image'];
        $title = trim(string: htmlspecialchars($_POST['title']));
        $body = trim(string: htmlspecialchars($_POST['body']));

    $errors=[];

    //title
    if(empty($title)){
        $errors[] = "title is required";
    }elseif(is_numeric($title)){
        $errors[] = "title must be string";
    }

    //body
    if(empty($body)){
        $errors[] = "body is required";
    }elseif(is_numeric($title)){
        $errors[] = "body must be string";
    }

    //image optional
    if(!empty($_FILES['image']['name'])){
      $image = $_FILES["image"];
    $image_name = $image["name"];
    $image_error = $image["error"];
    $image_tmpname = $image["tmp_name"];
    $image_size_MB = $image["size"]/(1024*1024);
    $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
     
    $ext = ["png","jpg","jpeg","webp"];
    if($image_error !=0){
        $errors[] = "image not correct";
    }elseif($image_size_MB>1){
        $errors[] = "image large size";
    }elseif(!in_array($image_ext, $ext)){
        $errors[] = "choose correct image";
    }

    $newName = uniqid().".".$image_ext;

    }else{
        $newName=$oldImage;
    }
     
    if(empty($errors)){
        $query = "update posts set title ='$title' , body='$body' , image='$newName' where id =$id";
        $runQeury = mysqli_query($conn, $query);
        if($runQeury){
            if(!empty($_FILES['image']['name'])){
                unlink("..uploads/$oldImage");
                move_uploaded_file($image_tmpname,"../uploads/$newName");
            }
            $_SESSION['success']="post updated successfully ";
            header("location:../viewPost.php?id=$id");
        }else{
        $_SESSION['errors'] = ["error while update"];
        header("location:../editPost.php?id=$id");
        }
    }else{
        $_SESSION['errors'] = $errors;
        header("location:../editPost.php?id=$id");
    }
}
}