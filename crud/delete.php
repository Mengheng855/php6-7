<?php
    include 'connection.php';
    if(isset($_POST['btnDelete'])){
        $id=$_POST['btnDelete'];
        $delete="DELETE FROM tbl_student WHERE id='$id'";
        $ex=mysqli_query($conn,$delete);
        if($ex){
            echo '<script>window.location.href="table.php"</script>';
        }
    }