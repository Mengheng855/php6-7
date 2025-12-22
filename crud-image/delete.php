<?php
    include 'conn.php';
    if(isset($_POST['btnDelete'])){
        $id=$_POST['btnDelete'];
        $delete="DELETE FROM tbl_product WHERE id='$id'";
        $result=mysqli_query($conn,$delete);
        if($result){
            header('location: table.php');
        }
    }