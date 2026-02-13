<?php

$host = 'postgres';
$db   = 'database';
$user = 'user';
$pass = 'password';

$pgConn = pg_connect("host=$host dbname=$db user=$user password=$pass");

$sql = "SELECT id, name, grade, gpa FROM students";
$where = [];
$order = "name ASC";

if (!empty($_GET['grade'])) {
    $grade = intval($_GET['grade']);
    $where[] = "grade = $grade";
}

if (!empty($_GET['name'])) {
    $name = $_GET['name'];
    $where[] = "name LIKE '%$name%'";
}

if (!empty($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'name_asc':  $order = "name ASC";  break;
        case 'name_desc': $order = "name DESC"; break;
        case 'grade_asc': $order = "grade ASC"; break;
        case 'grade_desc': $order = "grade DESC"; break;
        case 'gpa_asc':   $order = "gpa ASC";   break;
        case 'gpa_desc':  $order = "gpa DESC";  break;
    }
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY $order";

// VULNERABLE: pg_query allows stacked queries
$result = pg_query($pgConn, $sql);
$students = pg_fetch_all($result);

header('Content-Type: application/json');
echo json_encode($students);
