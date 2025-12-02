<?php
if (isset($_POST["delete"])) {

    $matric_no = trim($_POST["matric_no"]);

    // SQL Server connection info
    $serverName = "DESKTOP-QAS4BCD\\SQLEXPRESS";
    $connectionOptions = [
        "Database" => "University_DB",
        "TrustServerCertificate" => true
    ];

    $conn = sqlsrv_connect($serverName, $connectionOptions);

    if ($conn === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // First check if the record exists
    $checkSql = "SELECT * FROM Students WHERE matric_no = ?";
    $checkStmt = sqlsrv_query($conn, $checkSql, array($matric_no));

    if ($checkStmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (!sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC)) {
        echo "<h3 style='color:red; text-align:center;'>Student not found.</h3>";
        exit();
    }

    // Delete the student
    $deleteSql = "DELETE FROM Students WHERE matric_no = ?";
    $deleteStmt = sqlsrv_query($conn, $deleteSql, array($matric_no));

    if ($deleteStmt) {
        echo "<h3 style='color:green; text-align:center;'>Student deleted successfully.</h3>";
    } else {
        echo "<h3 style='color:red; text-align:center;'>Failed to delete student.</h3>";
    }

    sqlsrv_close($conn);
}
?>
