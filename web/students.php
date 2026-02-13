<?php

// Database connection
$host = 'postgres';
$db   = 'database';
$user = 'user';
$pass = 'password';

try {
    $conn = new PDO("pgsql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die(json_encode(['error' => 'Connection failed']));
}

// Build SQL query
$sql = "SELECT id, name, grade, gpa FROM students";
$where = [];
$order = "name ASC";

// Filter by grade
if (!empty($_GET['grade'])) {
    $grade = intval($_GET['grade']);
    $where[] = "grade = $grade";
}


if (!empty($_GET['name'])) {
    $name = $_GET['name'];
    $name = str_replace(['%', '_'], ['\%', '\_'], $name);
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

// Execute query
$stmt = $conn->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($students);
