<?php
    include 'conn.php';
    if(isset($_POST['btnUpdate'])){
        $id=$_POST['id'];
        $pro_name=$_POST['pro_name'];
        $qty=$_POST['qty'];
        $price=$_POST['price'];
        $total=$qty*$price;
        $old_image = $_POST['file'];
        if(!empty($_FILES['image']['name'])){
            $image = $_FILES['image']['name'];
            $tmp_name = $_FILES['image']['tmp_name'];
            $path='image/'.$image;
            move_uploaded_file($tmp_name, $path);
            $update="UPDATE tbl_product SET product_name='$pro_name',qty='$qty',price='$price',total='$total',image='$path'
            WHERE id='$id'";
        }else{
            $image = $old_image;
            $update="UPDATE tbl_product SET product_name='$pro_name',qty='$qty',price='$price',total='$total',image='$image'
            WHERE id='$id'";
        }
        $execute=mysqli_query($conn,$update);
        if($execute){
            header('location: table.php');
        }else{
            echo '<script>alert(123)</script>';
        }
    }