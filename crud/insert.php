<?php
    include 'connection.php';
    if(isset($_POST['btnSubmit'])){
        $username=$_POST['username'];
        $gender=$_POST['gender'];
        $email=$_POST['email'];
        $insert="INSERT INTO tbl_student (username,gender,email) VALUES ('$username','$gender','$email')";
        $ex=mysqli_query($conn,$insert);
        if($ex){
            header('location: table.php');
        }else{
            header('location: form.php');
        }
    }