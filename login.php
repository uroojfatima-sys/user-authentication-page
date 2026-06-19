<?php
header('Content-Type: application/json');
require_once 'config.php';
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}
 
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
 
// --- Validation ---
if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required.']);
    exit;
}
 
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}
 
// --- Fetch user ---
$stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
 
if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'No account found with this email.']);
    exit;
}
 
$user = $result->fetch_assoc();
 
if (!password_verify($password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'Incorrect password. Please try again.']);
    exit;
}
 
// --- Success ---
session_start();
$_SESSION['user_id']   = $user['id'];
$_SESSION['user_name'] = $user['full_name'];
$_SESSION['user_email']= $email;
 
echo json_encode([
    'success' => true,
    'message' => 'Login successful! Welcome back, ' . htmlspecialchars($user['full_name']) . '.',
    'name'    => $user['full_name']
]);
 
$stmt->close();
$conn->close();
?>