<!-- Dev: Murillo C. M. Andrade 
level: begginer / 2026
crud php project
tranning -> git, php, mariaDB, Html/css/javascript -->

<!--<?php require("../config/connection.php");?> -->

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>crud_php </title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body>
        <?php include ("../inc/navbar.php"); ?>
        
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add User
                                <a href="../" class="btn btn-danger float-end">Back</a>
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="container-fluid">
                                <form action="../actions/add-user.php" method="POST" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="my-3">
                                                <label for="name">Name</label>
                                                <input type="text" name="name" class="form-control">
                                            </div>
                                            <div class="my-3">
                                                <label for="email">Email</label>
                                                <input type="text" name="email" class="form-control">
                                            </div>
                                            <div class="row">
                                                <div class="my-3 col-6">
                                                    <label for="phone_number">Phone Number</label>
                                                    <input type="text" name="phone_number" class="form-control">
                                                </div>
                                                <div class="my-3 col-6">
                                                    <label for="birthdate">Birthdate</label>
                                                    <input type="date" name="birthdate" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-9">
                                                        <input type="file" name="photo" class="form-control mt-5 ">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <a href="" class="btn btn-primary float-end mt-5">View</a>
                                                    </div>
                                                </div>
                                                <div class="row mt-3">
                                                    <div class="box w-100 bg-dark" style="height: 200px;">
                                                    </div>
                                                </div>

                                                
                                            </div>

                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="mb-3 col-4">
                                            <label for="password">Password</label>
                                            <input type="password" name="password" class="form-control">
                                        </div>
                                        <div class="mb-3 col-4">
                                            <label for="cpassword">Confirm Password</label>
                                            <input type="password" name="cpassword" class="form-control">
                                        </div>
                                        <div class="col-4 justify-content-center my-3 px-5">
                                            <button type="submit" name="add-user" class="btn btn-success">Submit</button>
                                            <button type="reset" class="btn btn-danger float-end">Clean</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <?php include ("../inc/footer.php"); ?>  
    </body>
</html>
    