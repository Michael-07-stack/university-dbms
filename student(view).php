<!-- <!DOCTYPE html>
<html>
<head>
  <title>View Students - DBMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>View Student Records</header>

<nav>
  <a href="index.html">Dashboard</a>
  <a href="student(create).html">Add Student</a>
</nav>

<div class="container">
  <h2>Registered Students</h2>
  <table>
    <tr>
      <th>Matric No</th>
      <th>Name</th>
      <th>Program</th>
      <th>Level</th>
      <th>Email</th>
      <th>Contact</th>
    </tr>
    <tr>
      <td>SE/001/22</td>
      <td>Christopher Divine</td>
      <td>Software Engineering</td>
      <td>200</td>
      <td>christopherdivine@gmail.com</td>
      <td>08012345777</td>
    </tr>
  </table>
</div>

</body>
</html> -->




<?php
// 1. SQL Server connection info
$serverName = "DESKTOP-QAS4BCD\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "University_DB",
    "TrustServerCertificate" => true
];

// 2. Connect to SQL Server
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

// 3. SQL query to retrieve student records
$sql = "SELECT matric_no, first_name, last_name, department, level, email, phone FROM Students";
$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Students - DBMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>View Student Records</header>

<nav>
  <a href="index.html">Dashboard</a>
  <a href="student(create).html">Add Student</a>
</nav>

<div class="container">
  <h2>Registered Students</h2>

  <table>
    <tr>
      <th>Matric No</th>
      <th>Name</th>
      <th>Program</th>
      <th>Level</th>
      <th>Email</th>
      <th>Contact</th>
    </tr>

    <?php
    // 4. Loop through the rows and display them
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['matric_no'] . "</td>";
        echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
        echo "<td>" . $row['department'] . "</td>";
        echo "<td>" . $row['level'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['phone'] . "</td>";
        echo "</tr>";
    }
    ?>
    
  </table>

</div>

</body>
</html>
