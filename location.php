<?php
// location.php - Save GPS coordinates
$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $lat = $data['lat'] ?? 'unknown';
    $lon = $data['lon'] ?? 'unknown';
    $accuracy = $data['accuracy'] ?? 'unknown';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'];
    
    $log_entry = "[$timestamp] IP: $ip | Lat: $lat, Lon: $lon | Accuracy: $accuracy\n";
    
    // Save to main log file
    file_put_contents('saved.locations.txt', $log_entry, FILE_APPEND);
    
    // Also save as JSON for potential mapping
    $json_entry = [
        'timestamp' => $timestamp,
        'ip' => $ip,
        'latitude' => $lat,
        'longitude' => $lon,
        'accuracy' => $accuracy
    ];
    file_put_contents('locations.json', json_encode($json_entry, JSON_PRETTY_PRINT) . "\n", FILE_APPEND);
    
    // Create a marker file for each location
    $marker_file = "location_marker_" . date('Ymd_His') . ".txt";
    file_put_contents("captures/$marker_file", $log_entry);
    
    header('Content-Type: application/json');
    echo json_encode(['status' => 'saved']);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'No data received']);
}
?>