<?php 
    require 'connection.php';
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $id=$_POST['id'];
        $name=$_POST['name'];
        $gender=$_POST['gender'];
        $email=$_POST['email'];
        $position=$_POST['position'];
        $salary=$_POST['salary'];
        if(!empty($profile=$_FILES['profile']['name'])){
            $tmp_name=$_FILES['profile']['tmp_name'];
            $path='image/'.rand(1,999).'-'.$profile;
            move_uploaded_file($tmp_name,$path);
            $update="UPDATE tbl_employee SET name='$name', gender='$gender',
            email='$email',position='$position', salary='$salary',profile='$path' WHERE id='$id' ";
        }else{
            $update="UPDATE tbl_employee SET name='$name', gender='$gender',
            email='$email',position='$position', salary='$salary' WHERE id='$id' ";
        }

        $rs=$conn->query($update);
        if($rs){
            echo 'success';
        }
    }