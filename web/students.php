<?php

// Database connection - VULNERABLE
$host = 'postgres';
$db   = 'database';
$user = 'user';
$pass = 'password';

$conn = new PDO("pgsql:host=$host;dbname=$db", $user, $pass);

// Build SQL query
$sql = "SELECT id, name, grade, gpa FROM students";
$where = [];
$order = "name ASC";

// Filter by grade
if (!empty($_GET['grade'])) {
    $grade = intval($_GET['grade']);
    $where[] = "grade = $grade";
}

// VULNERABLE - No escaping, direct string interpolation
if (!empty($_GET['name'])) {
    $name = $_GET['name'];
    $where[] = "name LIKE '%$name%'";
}

// Sort
if (!empty($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'name_asc': $order = "name ASC"; break;
        case 'name_desc': $order = "name DESC"; break;
        case 'grade_asc': $order = "grade ASC"; break;
        case 'grade_desc': $order = "grade DESC"; break;
        case 'gpa_asc': $order = "gpa ASC"; break;
        case 'gpa_desc': $order = "gpa DESC"; break;
    }
}

// Apply conditions
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY $order";

// VULNERABLE - Using exec() which allows stacked queries
$conn->exec($sql);

// Now fetch the results
$stmt = $conn->query("SELECT id, name, grade, gpa FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($students);
