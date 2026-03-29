<!-- Dev: Murillo C. M. Andrade 
level: begginer / 2026
crud php project
tranning -> git, php, mariaDB, Html/css/javascript -->

<?php
    require("config/connection.php");
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>crud_php </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
<?php
    include ("inc/navbar.php");
?>
      <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>User list
                            <a href="pages/add-user.php" class="btn btn-primary float-end">Add user</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <table class=" table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Birthdate</th>
                                    <th>Phone</th>
                                    <th>actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Murillo César Martinez Andrade</td>
                                    <td>teste@gmail.com</td>
                                    <td>09/08/2007</td>
                                    <td>(15) 997489490</td>
                                    <td>
                                        <a href="" class="btn btn-secondary btn-sm">View</a>
                                        <a href="" class="btn btn-success btn-sm">Edit</a>
                                        <form action="" method="POST" class="d-inline">
                                            <button type="submit" name="" value="1" class="btn btn-danger btn-sm">
                                            Delete
                                            </button>
                                        </form>
                                        </td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
      </div>

    <h1>Hello, world!</h1>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
    