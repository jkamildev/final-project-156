    <?php 
    $conn = new mysqli("localhost","root","","SAU");
    if($conn->connect_errno){
        die("Database connection failed: " . $conn->connect_error);
    }
    ?>
