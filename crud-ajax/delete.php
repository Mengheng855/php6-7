<?php
    require 'connection.php';
    $id=$_POST['id'];
    $delete="DELETE FROM tbl_employee WHERE id='$id'";
    $ex=mysqli_query($conn,$delete);
    if($ex){
        echo 'success';
    }