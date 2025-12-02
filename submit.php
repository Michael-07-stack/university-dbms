<?php
if (isset($_POST["submit"])) {
    $firstname = $_POST["firstName"];
    $lastname = $_POST["lastName"];
    $matric = $_POST["matric"];
    $level = $_POST["level"];
    $program = $_POST["program"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];

    $serverName = "DESKTOP-QAS4BCD\SQLEXPRESS";
    $connectionOptions = [
        "Database" => "University_DB",
        "TrustServerCertificate" => true
    ];

    $conn = sqlsrv_connect($serverName, $connectionOptions);

    if ($conn === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Prepare SQL query using parameters
    $sql = "INSERT INTO Students (matric_no, first_name, last_name, department, level, email, phone) VALUES (?, ?, ?, ?, ?, ?, ?)";

     $params = array($matric, $firstname, $lastname, $program, $level, $email, $phone);

     $results = sqlsrv_query($conn, $sql, $params);
     if($results){
        echo "<script>alert('Student added successfully');</script>";
    }else{
        echo "Insertion Error";
     } 

}
?>










