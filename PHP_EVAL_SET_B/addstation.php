<?php
include 'db.php';
if (!isset($_SESSION['id'])) {
    header("location: login.php");
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

     
    $sql = $conn -> prepare('
        insert into charging_stations (station_name,staion_location,city,connector_type,charging_power,station_status,technician_name,technician_email,last_inspection_date_) values
        (?,?,?,?,?,?,?,?,?)
    ');


    $sql -> bind_param('ssssissss',$_POST['name'],$_POST['location'],$_POST['city'],$_POST['type'],$_POST['power'],$_POST['status'],$_POST['tech_name'],$_POST['tech_email'],$_POST['inspect']);

    try {
        $sql -> execute(); 
        header('location:dashboard.php');
    
    } catch (\Throwable $th) {
        echo "wrong";
    }

}   



?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Add Station</title>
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
                    <form action="" method="post">
                        
                        <div class="mx-auto col-4 text-center">
                            <form action="" method="post">
                                
                <h3>Add Station</h3>
                <div class="form-floating mb-3">
                    <input
                    type="text"
                    class="form-control"
                    name="name"
                    id="name"
                    placeholder="name"
                    />
                    <label for="name">Enter station Name</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input
                    type="text"
                    class="form-control"
                    name="location"
                    id="location"
                    placeholder=""
                    />
                    <label for="location">Enter Station station_location</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input
                    type="text"
                    class="form-control"
                    name="city"
                    id="city"
                    placeholder="city"
                    />
                    <label for="city">Enter Station City</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input
                    type="text"
                    class="form-control"
                    name="type"
                    id="type"
                    placeholder="type"
                    />
                    <label for="type">Enter Connector Typetext</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input
                    type="number"
                    class="form-control"
                    name="power"
                    id="power"
                    placeholder="power"
                    />
                    <label for="power">Enter Charging Power</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                    type="text"
                    class="form-control"
                    name="status"
                    id="status"
                    placeholder="status"
                    />
                    <label for="status">Enter Charging Status</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                    type="text"
                    class="form-control"
                    name="tech_name"
                    id="tech_name"
                    placeholder=""
                    />
                    <label for="tech_name">Enter Technician Name</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                    type="email"
                    class="form-control"
                    name="tech_email"
                    id="tech_email"
                    placeholder=""
                    />
                    <label for="formId1">Enter Technician Email</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                    type="date"
                    class="form-control"
                    name="inspect"
                    id="inspect"
                    placeholder=""
                    />
                    <label for="inspect">Enter Last Inspection date</label>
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
