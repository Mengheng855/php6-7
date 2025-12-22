<?php
    include 'connection.php';
    if(isset($_POST['btnSubmit'])){
        $id=$_POST['id'];
        $username=$_POST['username'];
        $gender=$_POST['gender'];
        $email=$_POST['email'];
        $edit="UPDATE tbl_student SET username='$username',gender='$gender',email='$email' WHERE id='$id'";
        $ex=mysqli_query($conn,$edit);
        if($ex){
            header('location: table.php');
        }else{
            header('location: formEdit.php');
        }
    }