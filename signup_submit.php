<?php
// Handles signup form submissions and stores them in MySQL (XAMPP).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signup.html');
    exit;
}

require_once __DIR__ . '/db_connect.php';

try {
    $conn = get_db_connection(true);
} catch (RuntimeException $e) {
    $message = urlencode('Database connection failed: ' . $e->getMessage());
    header('Location: signup.html?status=error&message=' . $message);
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$rawPassword = $_POST['password'] ?? '';
$redirectTo = trim($_POST['redirect_to'] ?? 'index.html');

if ($fullName === '' || $email === '' || $rawPassword === '') {
    $message = urlencode('Name, email, and password are required.');
    header('Location: signup.html?status=error&message=' . $message);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = urlencode('Please enter a valid email address.');
    header('Location: signup.html?status=error&message=' . $message);
    exit;
}

if (strlen($rawPassword) < 6) {
    $message = urlencode('Password must be at least 6 characters.');
    header('Location: signup.html?status=error&message=' . $message);
    exit;
}

$passwordHash = password_hash($rawPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare('INSERT INTO users (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)');
if (!$stmt) {
    $message = urlencode('Could not prepare insert statement.');
    header('Location: signup.html?status=error&message=' . $message);
    exit;
}

$stmt->bind_param('ssss', $fullName, $email, $phone, $passwordHash);

if (!$stmt->execute()) {
    if ($conn->errno === 1062) {
        $message = urlencode('That email is already registered.');
    } else {
        $message = urlencode('Could not save signup data.');
    }
    $stmt->close();
    $conn->close();
    header('Location: signup.html?status=error&message=' . $message);
    exit;
}

$stmt->close();
$conn->close();

$safeRedirect = 'index.html';
if (
    preg_match('/^[a-zA-Z0-9._-]+$/', $redirectTo) === 1
    && str_ends_with(strtolower($redirectTo), '.html')
    && strtolower($redirectTo) !== 'signup.html'
) {
    $safeRedirect = $redirectTo;
}

setcookie('site_member', '1', [
    'expires' => time() + (60 * 60 * 24 * 30),
    'path' => '/',
    'samesite' => 'Lax',
]);

header('Location: ' . $safeRedirect . '?signup=success');
exit;
?>
