<?php
// api/get_classes.php
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT c.id, c.class_name, COALESCE(u.fullname, '') as teacher_name, c.user_id, c.teacher_id
        FROM classes c
        LEFT JOIN users u ON (c.user_id IS NOT NULL AND c.user_id = u.id) OR (c.teacher_id IS NOT NULL AND c.teacher_id = u.id)
        ORDER BY c.class_name";
$res = $conn->query($sql);
$out = [];
if ($res) {
    while ($row = $res->fetch_assoc()) $out[] = $row;
}
echo json_encode($out);
