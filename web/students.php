<?php

// Database connection - VULNERABLE
$host = 'postgres';
$db   = 'database';
$user = 'user';
$pass = 'password';

$conn = new PDO("pgsql:host=$host;dbname=$db", $user, $pass);

// Build SQL query for injection (VULNERABLE)
$sql = "SELECT id, name, grade, gpa FROM students";
$where = [];
$order = "name ASC";

if (!empty($_GET['grade'])) {
    $grade = intval($_GET['grade']);
    $where[] = "grade = $grade";
}

// VULNERABLE - No escaping
if (!empty($_GET['name'])) {
    $name = $_GET['name'];
    $where[] = "name LIKE '%$name%'";
}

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

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY $order";

// VULNERABLE - exec() allows stacked queries
$conn->exec($sql);

// Fetch results safely for display
$displayWhere = [];
if (!empty($_GET['name'])) {
    $displayWhere[] = "name ILIKE :name";
}
if (!empty($_GET['grade'])) {
    $displayWhere[] = "grade = :grade";
}

$displaySql = "SELECT id, name, grade, gpa FROM students";
if (!empty($displayWhere)) {
    $displaySql .= " WHERE " . implode(" AND ", $displayWhere);
}
$displaySql .= " ORDER BY $order";

$stmt = $conn->prepare($displaySql);
$params = [];
if (!empty($_GET['name'])) $stmt->bindValue(':name', '%' . $_GET['name'] . '%');
if (!empty($_GET['grade'])) $stmt->bindValue(':grade', intval($_GET['grade']));
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($students);
