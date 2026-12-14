```php
<?php

// ===== Task 1: connect to MySQL, create the database and select it =====
try {
    $conn = mysqli_connect("localhost", "root", "");
    mysqli_set_charset($conn, "utf8mb4");

    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS clinic");
    mysqli_select_db($conn, "clinic");
} catch (mysqli_sql_exception $e) {
    die("Connection failed: " . $e->getMessage());
}


// ===== Task 2: create the patients table =====
$sql = "CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    department VARCHAR(50) NOT NULL
)";

mysqli_query($conn, $sql);


// ===== Task 3 (Create): insert four patients with a prepared statement =====
$patients = [
    ["Rahim", 45, "Medicine"],
    ["Karim", 35, "Surgery"],
    ["Sakib", 50, "Neurology"],
    ["Nadia", 28, "Dental"]
];

$stmt = mysqli_prepare($conn, "INSERT INTO patients (name, age, department) VALUES (?, ?, ?)");

foreach ($patients as $patient) {
    $name = $patient[0];
    $age = $patient[1];
    $department = $patient[2];

    mysqli_stmt_bind_param($stmt, "sis", $name, $age, $department);
    mysqli_stmt_execute($stmt);

    echo "New patient added. ID: " . mysqli_insert_id($conn) . "<br>";
}


// ===== Task 4 (Read): show patients aged 40 or older =====
$minAge = 40;

$stmt = mysqli_prepare($conn, "SELECT id, name, age, department FROM patients WHERE age >= ?");
mysqli_stmt_bind_param($stmt, "i", $minAge);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

echo "<h3>Patients aged 40 or older</h3>";

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Name</th><th>Age</th><th>Department</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>" . $row["id"] . "</td><td>"
        . htmlspecialchars($row["name"]) . "</td><td>"
        . $row["age"] . "</td><td>"
        . htmlspecialchars($row["department"]) . "</td></tr>";
}

echo "</table>";


// ===== Task 5 (Update): change department of patient id 1 =====
$id = 1;
$newDepartment = "Cardiology";

$stmt = mysqli_prepare($conn, "UPDATE patients SET department = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $newDepartment, $id);
mysqli_stmt_execute($stmt);

echo "<p>" . mysqli_stmt_affected_rows($stmt) . " row updated</p>";


// ===== Task 6 (Delete): remove patient id 4 =====
$id = 4;

$stmt = mysqli_prepare($conn, "DELETE FROM patients WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

echo "<p>" . mysqli_stmt_affected_rows($stmt) . " row deleted</p>";


// ===== Task 7: show all patients, then close the connection =====
function showPatients($conn): void
{

    $result = mysqli_query($conn, "SELECT id, name, age, department FROM patients ORDER BY id");

    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Name</th><th>Age</th><th>Department</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>" . $row["id"] . "</td><td>"
            . htmlspecialchars($row["name"]) . "</td><td>"
            . $row["age"] . "</td><td>"
            . htmlspecialchars($row["department"]) . "</td></tr>";
    }

    echo "</table>";
}

echo "<h3>All patients after update and delete</h3>";

showPatients($conn);

mysqli_close($conn);

?>