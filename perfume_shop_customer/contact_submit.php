<?php
session_start();
header('Content-Type: application/json');

require_once "db.php";

// Read JSON body (Fetch sends JSON)
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// Basic sanitization
$name    = trim($data['name'] ?? '');
$email   = trim($data['email'] ?? '');
$message = trim($data['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
  echo json_encode(['success' => false, 'error' => 'Missing fields']); 
  exit;
}

// Insert into contacts table
$stmt = $conn->prepare("INSERT INTO contacts (full_name, email, message) VALUES (?, ?, ?)");
if (!$stmt) {
  echo json_encode(['success' => false, 'error' => 'DB prepare error']);
  exit;
}
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {

  setcookie('user_name', $name, time() + 60*60*24*365, '/');
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'error' => 'DB execution error']);
}

$stmt->close();
$conn->close();
