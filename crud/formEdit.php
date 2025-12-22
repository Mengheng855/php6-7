<?php
    include 'connection.php';
    $id=$_GET['id'];
    $select="SELECT * FROM tbl_student WHERE id='$id'";
    $rs=mysqli_query($conn,$select);
    $row=mysqli_fetch_assoc($rs);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container w-50 shadow mt-4 p-5">
        <h1>Form</h1>
        <form action="edit.php" method="post">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <div class="mb-2">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" value="<?= $row['username'] ?>" name="username" class="form-control" placeholder="Enter ur username...">
            </div>
            <div class="mb-2">
                <label for="gender" class="form-label">Gender</label>
                <select name="gender"  class="form-select"  id="gender">
                    <option value="male" <?= $row['gender']=='male'? 'selected':'' ?>>Male</option>
                    <option value="female" <?= $row['gender']=='female'? 'selected':''?>>female</option>
                </select>
            </div>
            <div class="mb-2">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" value="<?= $row['email'] ?>" class="form-control" placeholder="Enter ur email...">
            </div>
            <button name="btnSubmit" class="btn btn-success float-end">Submit</button>
        </form>
    </div>
</body>
</html>