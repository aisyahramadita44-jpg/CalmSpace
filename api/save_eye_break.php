<?php
require '../config/koneksi.php';
header('Content-Type: application/json');
$stmt = mysqli_prepare($conn, "INSERT INTO eye_breaks (duration_seconds) VALUES (20)");
echo json_encode(['success'=>mysqli_stmt_execute($stmt)]);
