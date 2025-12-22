<?php
    include 'conn.php';
    if(isset($_POST['btnSave'])){
        if(!is_dir('image')){
            mkdir('image',0777,true);
        }
        $pro_name=$_POST['pro_name'];
        $qty=$_POST['qty'];
        $price=$_POST['price'];
        $total=$qty*$price;
        $image=$_FILES['image']['name'];
        $tmp_name=$_FILES['image']['tmp_name'];
        $path='image/'.$image;
        move_uploaded_file($tmp_name,$path);
        $insert="INSERT INTO tbl_product (product_name,qty,price,total,image) 
                VALUES ('$pro_name','$qty','$price','$total','$image')";
        $execute=mysqli_query($conn,$insert);
        if($execute){
            header('location: table.php');
        }else{
            echo '<script>alert("can not insert")</script>';
            header('location: table.php');
        }
    }