<?php
$url = "http://localhost:8000/api/v1/announcements?limit=10";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);

if ($response === false) {
    echo "FastAPI Connection Failed: " . htmlspecialchars(curl_error($ch));
    curl_close($ch);
    exit;
}

$statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>StudentRide FastAPI Test</title>
</head>
<body>
    <h2>StudentRide FastAPI Announcements Test (HTTP <?php echo (int)$statusCode; ?>)</h2>
    <pre><?php echo htmlspecialchars(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></pre>
</body>
</html>