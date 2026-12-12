<?php
require '../config/koneksi.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true) ?? [];
$type = in_array($data['type'] ?? '', ['focus','break','breathing'], true) ? $data['type'] : 'focus';
$duration = max(0, min(600, (int)($data['duration'] ?? 0)));
$stmt = mysqli_prepare($conn, "INSERT INTO focus_sessions (session_type,duration_minutes,completed) VALUES (?,?,1)");
mysqli_stmt_bind_param($stmt, "si", $type, $duration);
echo json_encode(['success'=>mysqli_stmt_execute($stmt)]);
