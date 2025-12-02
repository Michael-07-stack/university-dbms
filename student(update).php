<?php
// Database connection
$serverName = "DESKTOP-QAS4BCD\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "University_DB",
    "TrustServerCertificate" => true
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Handle update
if (isset($_POST["update"])) {

    $matric = trim($_POST["matric"]);

    // Check if matric number was entered
    if ($matric === "") {
        echo "<script>alert('Please enter a matric number!');</script>";
    } else {

        // Check if student exists
        $checkSql = "SELECT * FROM Students WHERE matric_no = ?";
        $checkStmt = sqlsrv_query($conn, $checkSql, array($matric));

        if ($checkStmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        $student = sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC);

        if (!$student) {
            echo "<script>alert('Student with matric number not found!');</script>";
        } else {

            // Prepare update fields only if user filled them
            $fields = [];
            $params = [];

            if (!empty($_POST["firstName"])) {
                $fields[] = "first_name = ?";
                $params[] = $_POST["firstName"];
            }

            if (!empty($_POST["lastName"])) {
                $fields[] = "last_name = ?";
                $params[] = $_POST["lastName"];
            }

            if (!empty($_POST["program"]) && $_POST["program"] !== "Update Program") {
                $fields[] = "department = ?";
                $params[] = $_POST["program"];
            }

            if (!empty($_POST["email"])) {
                $fields[] = "email = ?";
                $params[] = $_POST["email"];
            }

            if (!empty($_POST["phone"])) {
                $fields[] = "contact = ?";
                $params[] = $_POST["phone"];
            }

            if (count($fields) === 0) {
                echo "<script>alert('No fields to update!');</script>";
            } else {
                // Build dynamic update query
                $sql = "UPDATE Students SET " . implode(", ", $fields) . " WHERE matric_no = ?";
                $params[] = $matric;

                $updateStmt = sqlsrv_query($conn, $sql, $params);

                if ($updateStmt) {
                    echo "<script>alert('Student updated successfully!');</script>";
                } else {
                    echo "<script>alert('Error updating student.');</script>";
                    die(print_r(sqlsrv_errors(), true));
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Student - DBMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>Edit Student Information</header>

<nav>
  <a href="index.html">Dashboard</a>
  <a href="student(view).php">View Students</a>
</nav>

<div class="container">
  <h2>Update Student Details</h2>

  <form action="" method="post">
    <input type="text" name="matric" placeholder="Enter Matric Number to Search" autocomplete="off" required>

    <input type="text" name="firstName" placeholder="Update First Name" autocomplete="off">
    <input type="text" name="lastName" placeholder="Update Last Name" autocomplete="off">

    <select name="program">
      <option>Update Program</option>
      <option>Computer Science</option>
      <option>Software Engineering</option>
      <option>Information Technology</option>
      <option>Cyber Security</option>
      <option>Medicine</option>
      <option>Engineering</option>
      <option>Business Administration</option>
      <option>Accounting</option>
      <option>Law</option>
      <option>Architecture</option>
    </select>

    <input type="email" name="email" placeholder="Update Email" autocomplete="off">
    <input type="text" name="phone" placeholder="Update Contact Number" autocomplete="off">

    <button class="btn" name="update">Update Student</button>
  </form>

</div>
</body>
</html>
