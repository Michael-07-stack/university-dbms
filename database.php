<?php
if (isset($_POST["submit"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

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
    $sql = "SELECT * FROM Admins WHERE username = ? AND password = ?";
    $params = array($username, $password);

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Check if any record matches
    if (sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        // echo "Login Successful!";

        // Redirect to dashboard if you want
        header("Location: index.html");
        exit();

    } else {
        echo "Invalid username or password!";
    }

    sqlsrv_close($conn);
}
?>







    <!-- // $sql = "INSERT INTO Students (StudentID, firstName, lastName, age) VALUES (?, ?, ?, ?)";

    // $params = array($id, $firstname, $lastname, $age);

    // $results = sqlsrv_query($conn, $sql, $params);
    // if($results){
    //     echo "Data Insertion Success";
    // }else{
    //     echo "Insertion Error";
    // } -->



