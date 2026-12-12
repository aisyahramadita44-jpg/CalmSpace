<?php
require_once __DIR__ . '/../config/koneksi.php';

$pageTitle = 'Focus & Breathing Studio';

// 1. TOTAL WAKTU FOKUS HARI INI
$todayFocus = (int)mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(duration_minutes),0) AS total
     FROM focus_sessions
     WHERE session_type='focus'
     AND DATE(created_at)=CURDATE()"
))['total'];

// 2. RELAKSASI MATA HARI INI
$todayBreaks = (int)mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM eye_breaks
     WHERE DATE(created_at)=CURDATE()"
))['total'];

// 3. SCREEN TIME HARI INI
$screenSeconds = 0;

$checkTable = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'screen_time_logs'"
);

if ($checkTable && mysqli_num_rows($checkTable) > 0) {
    $screenResult = mysqli_query(
        $conn,
        "SELECT COALESCE(SUM(seconds_used),0) AS total
         FROM screen_time_logs
         WHERE usage_date=CURDATE()"
    );
    if ($screenResult) {
        $screenSeconds = (int)mysqli_fetch_assoc(
            $screenResult
        )['total'];
    }
}

$screenMinutes = (int)floor($screenSeconds / 60);
$screenHours = intdiv($screenMinutes, 60);
$screenRemainder = $screenMinutes % 60;

$screenProgress = min(
    100,
    (int)round(($screenMinutes / 360) * 100)
);

// 4. SKOR KESEIMBANGAN DIGITAL
$focusPoints = min(40, (int)round($todayFocus / 60 * 40));
$breakPoints = min(30, $todayBreaks * 10);

$screenPoints = $screenMinutes <= 360
    ? 30
    : max(0, 30 - (int)ceil(($screenMinutes - 360) / 60) * 5);

$wellnessScore = min(
    100,
    $focusPoints + $breakPoints + $screenPoints
);

if ($wellnessScore >= 80) {
    $scoreLabel = 'Kebiasaan digital sangat baik';
} elseif ($wellnessScore >= 60) {
    $scoreLabel = 'Kebiasaan digital cukup baik';
} else {
    $scoreLabel = 'Ayo bangun kebiasaan digital sehat';
}

$insightMessage = $todayFocus >= 25
    ? 'Kamu sudah meluangkan waktu untuk fokus. Pertahankan ritme dan sisipkan waktu istirahat.'
    : 'Mulai dengan satu sesi fokus singkat, lalu beri jeda untuk beristirahat. Langkah kecil tetap berarti!';

?>
