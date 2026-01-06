<?php
    try {
        $conn=mysqli_connect('localhost','root','','db_php_6_7');
    } catch (Exception $e) {
        echo 'error:',$e->getMessage();
    }