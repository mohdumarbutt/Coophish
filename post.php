<?php
// post.php - Save webcam snapshots as PNG files
$data = json_decode(file_get_contents('php://input'), true);

if ($data && isset($data['image'])) {
    // Decode base64 image
    $image_data = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $data['image']));
    
    if ($image_data) {
        $timestamp = date('Ymd_His');
        $filename = "captures/cam_$timestamp.png";
        
        // Save image file
        file_put_contents($filename, $image_data);
        
        // Also save a text marker file for easier tracking
        $marker_file = "captures/marker_$timestamp.txt";
        $ip = $_SERVER['REMOTE_ADDR'];
        file_put_contents($marker_file, "Image saved: $filename\nIP: $ip\nTimestamp: " . date('Y-m-d H:i:s'));
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'saved', 'file' => $filename]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid image data']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'No image data received']);
}
?>