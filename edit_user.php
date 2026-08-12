<?php
require_once __DIR__ . '/db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: users.php?status=Invalid user ID.');
    exit;
}

try {
    $conn = get_db_connection(true);
} catch (RuntimeException $e) {
    die('Database error: ' . htmlspecialchars($e->getMessage()));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($fullName === '' || $email === '') {
        $error = 'Name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $conn->prepare('UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?');
        if ($stmt) {
            $stmt->bind_param('sssi', $fullName, $email, $phone, $id);
            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                header('Location: users.php?status=User updated successfully.');
                exit;
            }
            if ($conn->errno === 1062) {
                $error = 'That email is already registered by another user.';
            } else {
                $error = 'Could not update user.';
            }
            $stmt->close();
        } else {
            $error = 'Could not prepare update statement.';
        }
    }
}

$stmt = $conn->prepare('SELECT id, full_name, email, phone FROM users WHERE id = ?');
if (!$stmt) {
    $conn->close();
    die('Could not prepare lookup statement.');
}
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    $conn->close();
    header('Location: users.php?status=User not found.');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>
<style>
    body { font-family: sans-serif; margin: 2rem; }
    form { max-width: 520px; display: grid; gap: 0.75rem; }
    label { font-weight: 600; }
    input { width: 100%; padding: 0.55rem 0.65rem; border: 1px solid #ccc; border-radius: 8px; }
    button { width: fit-content; padding: 0.55rem 0.85rem; }
    .error { color: #b91c1c; }
</style>
</head>
<body>
<h1>Edit User #<?= (int)$user['id'] ?></h1>
<?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form method="POST" action="edit_user.php?id=<?= (int)$user['id'] ?>">
    <div>
        <label for="full_name">Full Name</label>
        <input id="full_name" name="full_name" type="text" maxlength="100" required value="<?= htmlspecialchars($user['full_name']) ?>">
    </div>
    <div>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="120" required value="<?= htmlspecialchars($user['email']) ?>">
    </div>
    <div>
        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="text" maxlength="30" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
    </div>
    <button type="submit">Save Changes</button>
</form>
<p><a href="users.php">Back to users list</a></p>
<?php $conn->close(); ?>
</body>
</html>
