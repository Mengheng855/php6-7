<?php
    require 'connection.php';
    if($_SERVER['REQUEST_METHOD']=='POST'){
        if(!is_dir('image')){
            mkdir('image',0777,true);
        }
        $name=$_POST['name'];
        $gender=$_POST['gender'];
        $email=$_POST['email'];
        $position=$_POST['position'];
        $salary=$_POST['salary'];
        $profile=$_FILES['profile']['name'];
        $tmp_name=$_FILES['profile']['tmp_name'];
        $path='image/'.rand(1,999).'-'.$profile;
        move_uploaded_file($tmp_name,$path);
        $insert="INSERT INTO tbl_employee (name,gender,email,position,salary,profile) 
                VALUES ('$name','$gender','$email','$position','$salary','$path')";
        $ex=$conn->query($insert);
        $select="SELECT id,created_at,updated_at,profile FROM tbl_employee ORDER BY id DESC LIMIT 1";
        $result=mysqli_query($conn,$select);
        $row=mysqli_fetch_assoc($result);
        echo json_encode($row);
    }