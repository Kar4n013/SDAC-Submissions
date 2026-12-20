<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = $conn -> prepare('
        select password from users where email = ?
    ');

    $sql -> bind_param('s',$_POST['email']);
    $sql -> execute();
    $sql -> bind_result($password);
    $sql -> fetch();
    $sql -> close();
    if (password_verify($_POST['password'],$password)) {
    $_SESSION['email'] = $_POST['email'];
    $usql = $conn -> prepare('
        select id,full_name from users where email = ?
    ');

    $usql -> bind_param('s',$_SESSION['email']);
    $usql -> execute();
    $usql -> bind_result($id,$name);
    $usql -> fetch();

    $_SESSION['id'] = $id;
    $_SESSION['name'] = $name;
    
        header("location: dashboard.php");
    }else{
        echo 'invalid';
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Login</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>

        <div class="mx-auto col-4 text-center">
            <form action="" method="post">

                
                
                <h3>Login</h3>
                
                <div class="form-floating mb-3">
                    <input
                    type="email"
                    class="form-control"
                    name="email"
                    id="email"
                    placeholder="email"
                    />
                    <label for="formId1">Enter Email</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input
                    type="password"
                    class="form-control"
                    name="password"
                    id="password"
                    placeholder="password"
                    />
                    <label for="password">Enter Password</label>
                </div>
                <button
                type="submit"
                class="btn btn-primary"
                >
                Submit
            </button>
            
            
            
            
           
    </form>
     <a href="register.php">
                <button
                type="submit"
                class="btn btn-primary"
                >
                Register
            </button>
            
        </a>
    </div>
    
    
</main>
<footer>
    <!-- place footer here -->
</footer>
<!-- Bootstrap JavaScript Bundle (includes Popper) -->
<script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
    </html>
    