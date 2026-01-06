<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Table</title>
    <!-- jquery cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        table th {
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: .05em;
        }

        table tbody tr {
            transition: all .2s ease-in-out;
        }

        .avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #dee2e6;
        }

        .badge-gender-male {
            background-color: #0d6efd;
        }

        .badge-gender-female {
            background-color: #d63384;
        }

        .salary {
            font-weight: 600;
            color: #198754;
        }

        .table thead th {
            position: sticky;
            top: 0;
            z-index: 1;
        }
    </style>
</head>

<body>

    <div class="container my-5">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold">Employee List</h4>
                <!-- Button trigger modal -->
                <button id="add" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    +Employee
                </button>
            </div>

            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Email</th>
                            <th>Position</th>
                            <th>Salary</th>
                            <th>Created</th>
                            <th>Updated</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php
                        include 'connection.php';
                        $select = "SELECT * FROM tbl_employee";
                        $rs = mysqli_query($conn, $select);
                        while ($row = mysqli_fetch_assoc($rs)) {
                            echo '
                                    <tr>
                                        <td>' . $row['id'] . '</td>
                                        <td>
                                            <img src="' . $row['profile'] . '" class="avatar">
                                        </td>
                                        <td class="fw-semibold">' . $row['name'] . '</td>
                                        <td>
                                            <span class="badge badge-gender-male">' . $row['gender'] . '</span>
                                        </td>
                                        <td>' . $row['email'] . '</td>
                                        <td><p class="text-danger">' . $row['position'] . '</p></td>
                                        <td class="salary">$' . $row['salary'] . '</td>
                                        <td>' . $row['created_at'] . '</td>
                                        <td>' . $row['updated_at'] . '</td>
                                        <td>
                                            <button data-bs-toggle="modal" data-bs-target="#exampleModal" id="edit" class="btn btn-sm btn-outline-primary">Edit</button>
                                            <button type="button" name="btnDelete" class="btn btn-sm btn-outline-danger"  id="btnDelete">Delete</button>
                                        </td>
                                    </tr>
                                ';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Employee</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="employeeForm" action="" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="text" id="id" name="id">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name">
                        </div>
                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select" id="gender" name="gender">
                                <option value="">Select gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Enter email address">
                        </div>
                        <div class="mb-3">
                            <label for="position" class="form-label">Position</label>
                            <select class="form-select" id="position" name="position">
                                <option value="" disabled selected>Select position</option>
                                <option value="Web-Developer">Web-Developer</option>
                                <option value="App-Developer">App-Developer</option>
                                <option value="HR">HR</option>
                                <option value="Manager">Manager</option>
                                <option value="Designer">Designer</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="salary" class="form-label">Salary</label>
                            <input type="number" class="form-control" id="salary" name="salary"
                                placeholder="Enter salary amount" step="0.01">
                        </div>
                        <div class="mb-3">
                            <label for="profile" class="form-label">Profile</label> <br>
                            <img id="image"
                                src="https://i.pinimg.com/1200x/6e/59/95/6e599501252c23bcf02658617b29c894.jpg"
                                width="100px" height="100px" class="rounded-circle" alt="">
                            <input type="file" class="form-control" id="profile" name="profile">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-warning" id="update">Update</button>
                        <button type="button" data-bs-dismiss="modal" id="save" name="btnSubmit" class="btn btn-primary">Save Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<script>
    $(document).ready(function() {
        $('#profile').hide()
        $('#image').click(function() {
            $('#profile').click()
        })
        $('#profile').change(function() {
            const file = this.files[0]
            if (file) {
                const img = URL.createObjectURL(file)
                $('#image').attr('src', img)
            }
        })
        $('#add').click(function() {
            $('#save').show()
            $('#update').hide()
            $('#employeeForm')[0].reset()
            $('#image').attr('src', 'https://i.pinimg.com/1200x/6e/59/95/6e599501252c23bcf02658617b29c894.jpg')
        })

        $('#save').click(function() {
            const profile = $('#profile')[0].files[0];
            const name = $('#name').val()
            const gender = $('#gender').val()
            const email = $('#email').val()
            const position = $('#position').val()
            const salary = $('#salary').val()
            let formdata = new FormData()
            formdata.append('profile', profile)
            formdata.append('name', name)
            formdata.append('gender', gender)
            formdata.append('email', email)
            formdata.append('position', position)
            formdata.append('salary', salary)
            $.ajax({
                url: 'insert.php',
                method: 'POST',
                data: formdata,
                contentType: false,
                dataType: 'json',
                processData: false,
                success: function(res) {
                    $('tbody').append(`
                        <tr>
                            <td>${res.id}</td>
                            <td>
                                <img src="${res.profile}" class="avatar">
                            </td>
                            <td class="fw-semibold">${name}</td>
                            <td>
                                <span class="badge badge-gender-male">${gender}</span>
                            </td>
                            <td>${email}</td>
                            <td><p class="text-danger">${position}</p></td>
                            <td class="salary">$${salary}</td>
                            <td>${res.created_at}</td>
                            <td>${res.updated_at}</td>
                            <td>
                                <button data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-sm btn-outline-primary">Edit</button>
                                <button name="btnDelete" id="btnDelete" class="btn btn-sm btn-outline-danger">Delete</button>
                            </td>
                        </tr>
                    `);
                    $('#employeeForm')[0].reset()
                }
            })
        })
        $(document).on('click', '#btnDelete', function() {
            const row = $(this).closest('tr')
            const id = row.find('td:eq(0)').text().trim();
            if (!confirm("jg delete ot?")) return
            $.ajax({
                url: 'delete.php',
                method: 'POST',
                data: {
                    id
                },
                success: function(res) {
                    if (res == 'success') {
                        row.remove()
                    } else {
                        alert(123)
                    }
                }
            })
        })
        $(document).on('click', '#edit', function() {
            $('#save').hide()
            $('#update').show()
            const row = $(this).closest('tr')
            const id = row.find('td:eq(0)').text().trim()
            const name = row.find('td:eq(2)').text().trim()
            const gender = row.find('td:eq(3)').text().trim()
            const email = row.find('td:eq(4)').text().trim()
            const position = row.find('td:eq(5)').text().trim()
            const salaryText = row.find('td:eq(6)').text().trim();
            const salary = salaryText.slice(1);
            const profile = row.find('td:eq(1) img').attr('src')
            console.log(profile);
            $('#id').val(id)
            $('#name').val(name)
            $('#gender').val(gender)
            $('#email').val(email)
            $('#position').val(position)
            $('#salary').val(salary)
            $('#image ').attr('src', profile)

            $(document).on('click', '#update', function() {
                const profile = $('#profile')[0].files[0];
                const name = $('#name').val()
                const gender = $('#gender').val()
                const email = $('#email').val()
                const position = $('#position').val()
                const salary = $('#salary').val()
                let formdata = new FormData()
                formdata.append('id', id)
                formdata.append('profile', profile)
                formdata.append('name', name)
                formdata.append('gender', gender)
                formdata.append('email', email)
                formdata.append('position', position)
                formdata.append('salary', salary)

                $.ajax({
                    url: 'update.php',
                    method: 'POST',
                    data: formdata,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        alert(response)
                        $('tbody tr').each(function () {
                            if ($(this).find('td:eq(0)').text().trim() == id) {
                                $(this).find('td:eq(2)').text(name);
                                $(this).find('td:eq(3)').html(`
                                    <span class="badge badge-gender-male">${gender}</span>
                                `);
                                $(this).find('td:eq(4)').text(email);
                                $(this).find('td:eq(5)').html(`
                                    <p class="text-danger">${position}</p>
                                `);
                                $(this).find('td:eq(6)').text(salary);
                                const image = $('#image').attr('src');
                                $(this).find('td:eq(1) img').attr('src', image);
                            }
                        });
                    }
                })
            })
        })
    })
</script>