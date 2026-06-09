<?php
// ip.php - Log IP address and User-Agent
$ip = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$timestamp = date('Y-m-d H:i:s');

$log_entry = "[$timestamp] IP: $ip | User-Agent: $user_agent\n";

// Append to log file
file_put_contents('saved.ip.txt', $log_entry, FILE_APPEND);

// Also log to a detailed log
file_put_contents('ip_log.txt', $log_entry, FILE_APPEND);

// Return JSON response
header('Content-Type: application/json');
echo json_encode(['status' => 'logged', 'ip' => $ip]);
?>