<?php
require_once 'config.php';
require_once 'auth.php';

requireAdmin();

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ecd5e7;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        .btn {
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
        }

        .add {
            background: #10b981;
        }

        .edit {
            background: #3b82f6;
        }

        .delete {
            background: #ef4444;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>User Management</h2>

        <p>
            <a class="btn add" href="add_user.php">+ Add User</a>
        </p>

        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>

            <?php while ($user = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td>
                        <a class="btn edit" href="edit_user.php?id=<?= $user['id'] ?>">
                            Edit
                        </a>

                        <a class="btn delete"
                            href="delete_user.php?id=<?= $user['id'] ?>"
                            onclick="return confirm('Delete this user?')">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>

        </table>

    </div>

</body>

</html>