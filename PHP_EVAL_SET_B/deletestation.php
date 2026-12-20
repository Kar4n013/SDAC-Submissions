<?php


if (!isset($_SESSION['id'])) {
    header("location: login.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $station = $_GET['id'];

    $sql = $conn -> prepare('delete from charging_stations where id = ?');

    $sql -> bind_param('i',$station);
    

    $sql -> execute();
    
    if ($sql -> execute()) {
        echo '
            <script>alert("data deleted")</script>
        ';
        header("location: dashboard.php");
        
    }

    }

    
?>