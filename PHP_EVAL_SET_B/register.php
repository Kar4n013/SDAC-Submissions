<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = password_hash($_POST['password'],PASSWORD_DEFAULT);
     
    $sql = $conn -> prepare('
        insert into users (full_name,email,password,phone,dob,addresss,city,user_type,preferred_vehicle) values
        (?,?,?,?,?,?,?,?,?)
    ');


    $sql -> bind_param('sssisssss',$_POST['name'],$_POST['email'],$pass,$_POST['phone'],$_POST['dob'],$_POST['address'],$_POST['city'],$_POST['user'],$_POST['vehicle']);

    try {
        $sql -> execute(); 
        header('location:login.php');
    
    } catch (\Throwable $th) {
        echo "email exists";
    }

}   



?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Register</title>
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

                <h3>Register</h3>
                <div class="form-floating mb-3">
                    <input
                    type="text"
                    class="form-control"
                    name="name"
                    id="name"
                    placeholder="name"
                    />
                    <label for="name">Enter Full Name</label>
                </div>
                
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
                
                <div class="form-floating mb-3">
                    <input
                    type="number"
                    class="form-control"
                    name="phone"
                    id="phone"
                    placeholder="phone"
                    />
                <label for="phone">Enter Phone Number</label>
            </div>
            <div class="form-floating mb-3">
                <input
                type="date"
                class="form-control"
                name="dob"
                id="dob"
                placeholder="dob"
                />
                <label for="dob">Enter D.O.B</label>
            </div>
            
            <div class="form-floating mb-3">
                <input
                type="text"
                class="form-control"
                name="address"
                id="address"
                placeholder="address"
                />
                <label for="address">Enter Address</label>
            </div>
            
            <div class="form-floating mb-3">
                <input
                type="text"
                class="form-control"
                name="city"
                id="city"
                placeholder="city"
                />
                <label for="city">Enter City</label>
            </div>
            
            <div class="mb-3">
                
                <select
                class="form-select form-select-md"
                name="user"
                id="user"
                >
                <option selected>Select User Type</option>
                <option value="individual">Individual</option>
                <option value="business">Business</option>
                
            </select>
        </div>
        
        <div class="mb-3">
            
            <select
            class="form-select form-select-md"
            name="vehicle"
            id="vehicle"
            >
            <option selected>Select Vehicle Type</option>
            <option value="two">Two Wheeler</option>
            <option value="four">Four Wheeler</option>
            <option value="commercial">Commercial</option>
            
        </select>
    </div>
    
    <button
    type="submit"
    class="btn btn-primary"
    >
    Submit
</button>



</form>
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
