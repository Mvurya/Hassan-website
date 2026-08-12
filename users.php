<?php
require_once __DIR__ . '/db_connect.php';

try {
    $conn = get_db_connection(true);
} catch (RuntimeException $e) {
    die('Database error: ' . htmlspecialchars($e->getMessage()));
}

$result = $conn->query('SELECT id, full_name, email, phone, created_at FROM users ORDER BY id DESC');
if ($result === false) {
    $conn->close();
    die('Could not fetch users.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users</title>
<style>
    body { font-family: sans-serif; margin: 2rem; }
    .actions-top { margin-bottom: 1rem; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ccc; padding: 0.5rem 0.75rem; text-align: left; }
    th { background: #f3f4f6; }
    a.action { margin-right: 0.5rem; text-decoration: none; }
    .edit { color: #0f766e; }
    .delete { color: #b91c1c; }
    .notice {
        margin-bottom: 1rem;
        padding: 0.6rem 0.8rem;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #f8fafc;
    }
</style>
</head>
<body>
<h1>Registered Users</h1>
<div class="actions-top">
    <a href="signup.html">Create New Signup</a>
</div>
<?php if (isset($_GET['status'])): ?>
    <div class="notice"><?= htmlspecialchars($_GET['status']) ?></div>
<?php endif; ?>
<table>
    <tr>
        <th>ID</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Created</th><th>Actions</th>
    </tr>
    <?php if ($result->num_rows === 0): ?>
    <tr>
        <td colspan="6">No users found yet.</td>
    </tr>
    <?php else: ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars((string)$row['id']) ?></td>
        <td><?= htmlspecialchars($row['full_name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['phone'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
        <td>
            <a class="action edit" href="edit_user.php?id=<?= (int)$row['id'] ?>">Edit</a>
            <a class="action delete" href="delete_user.php?id=<?= (int)$row['id'] ?>"
               onclick="return confirm('Delete this user?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
    <?php endif; ?>
</table>
<?php
$result->free();
$conn->close();
?>
</body>
</html>
