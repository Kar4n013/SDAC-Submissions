<?php
include 'db.php';

if (!isset($_SESSION['id'])) {
    header("location: login.php");
}

$sql = $conn -> query('select * from charging_stations');


?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Dashboard</title>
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
            <nav
                class="navbar navbar-expand-md navbar-light bg-light d-flex justify-content-evenly"
            >
             <h2>ChargePoint</h2>   
                        <form class="d-flex my-2 my-lg-0" action="addstation.php">
                            
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Add Charging station
                            </button>
                        </form>
                        <form class="d-flex my-2 my-lg-0">
                            
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Generate Excel
                            </button>
                        </form>
                        <form class="d-flex my-2 my-lg-0">
                            
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Generate PDF
                            </button>
                        </form>
                        <form class="d-flex my-2 my-lg-0" action="logout.php">
                            
                            <button
                                class="btn btn-outline-danger my-2 my-sm-0"
                                type="submit"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <!-- Flexbox container for aligning the toasts -->
            <div
                aria-live="polite"
                aria-atomic="true"
                class="d-flex justify-content-center align-items-center col-4"
                style="min-height: 200px"
            >
                <!-- Then put toasts within -->
                <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header">
                        
                        <strong class="me-auto"> welcome <?= $_SESSION['name'] ?> </strong>
                        <small>welcome to ChargePoint</small>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="toast"
                            aria-label="Close"
                        ></button>
                    </div>
                    
                </div>
            </div>

            <div id="carouselId" class="carousel slide " data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="0"
                        class="active"
                        aria-current="true"
                        aria-label="First slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="1"
                        aria-label="Second slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="2"
                        aria-label="Third slide"
                    ></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active mx-auto">
                        <img
                            src="uploads/fast_charging_station.png"
                            class="w-75 h-25 d-block mx-auto"
                            alt="First slide"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Fast Charging station</h3>
                            <p>fast</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img
                            src="uploads/public_ev_charging.png"
                            class="w-75 h-25 d-block mx-auto"
                            alt="Second slide"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Public EV Charging</h3>
                            <p>public</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img
                            src="uploads/smart_charging_infra.png"
                            class="w-75 h-25 d-block mx-auto"
                            alt="Third slide"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Smart Charging Infrastructure</h3>
                            <p>smart</p>
                        </div>
                    </div>
                </div>
                <button
                    class="carousel-control-prev"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="prev"
                >
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button
                    class="carousel-control-next"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="next"
                >
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            

            <br><br>


            
            <div class="read_table mx-auto p-2 m-3" >


                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-primary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">id</th>
                                <th scope="col">Station Name</th>
                                <th scope="col">Station Location</th>
                                <th scope="col">Station City</th>
                                <th scope="col">Connector Type</th>
                                <th scope="col">Charging Power</th>
                                <th scope="col">Station Status</th>
                                <th scope="col">Technician Name</th>
                                <th scope="col">Technician Email</th>
                                <th scope="col">Last Inspection Date</th>
                                <th scope="col">Operations</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                    while ($row = $sql -> fetch_assoc()) {
                            ?>
                            <tr class="">
                                <td> <?= $row['id'] ?> </td>
                                <td> <?= $row['station_name'] ?> </td>
                                <td> <?= $row['staion_location'] ?> </td>
                                <td> <?= $row['city'] ?> </td>
                                <td> <?= $row['connector_type'] ?> </td>
                                <td> <?= $row['charging_power'] ?> </td>
                                <td> <?= $row['station_status'] ?> </td>
                                <td> <?= $row['technician_name'] ?> </td>
                                <td> <?= $row['technician_email'] ?> </td>
                                <td> <?= $row['last_inspection_date_'] ?> </td>
                                
                                <td> <form action="station_update.php" method="get">

                                    <div class="mb-3">
                                        
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="id"
                                            id="id"
                                            aria-describedby="helpId"
                                            placeholder=""
                                            style="display:none;"
                                            value=" <?= $row['id'] ?> "
                                        />

                                    </div>
                                    

                                    <button
                                        type="submit"
                                        class="btn btn-warning m-2"
                                    >
                                        Update
                                    </button>
                                    
                                </form> 
                            
                                <form action="station_delete.php" method="get">
                                    <button
                                        type="submit"
                                        class="btn btn-danger m-2"
                                    >
                                        delete
                                    </button>
                                    
                                </form>

                            </td>
                            </tr>

                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                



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
       <script>
                const toastEl = document.querySelector(".toast");
                const toast = new bootstrap.Toast(toastEl);
                toast.show();
            </script>
</html>
