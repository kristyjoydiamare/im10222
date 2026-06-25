<?php
require_once 'config.php';
require_once 'auth.php';

requireAdmin();

$result = $conn->query("
    SELECT
        u.*,
        COUNT(p.id) AS product_count
    FROM users u
    LEFT JOIN products p
        ON u.id = p.added_by
    GROUP BY u.id
    ORDER BY u.id ASC
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>User Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ecd5e7;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h2 {
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #e72e5c;
            color: white;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .btn {
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            color: white;
            font-size: 14px;
        }

        .add {
            background: #64748b;
        }

        .edit {
            background: #3b82f6;
        }

        .delete {
            background: #ef4444;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            color: white;
            font-size: 13px;
            font-weight: bold;
        }

        .admin {
            background: #10b981;
        }

        .user {
            background: #6366f1;
        }

        .actions {
            display: flex;
            gap: 8px;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>User Management</h2>

            <a href="add_user.php" class="btn add">
                + Add User
            </a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <p style="color:green;font-weight:bold;">
                User added successfully.
            </p>
        <?php endif; ?>

        <table>

            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Products Added</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>

            <?php while ($user = $result->fetch_assoc()): ?>

                <tr>

                    <td><?= $user['id'] ?></td>

                    <td>
                        <?= htmlspecialchars($user['username']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['email']) ?>
                    </td>

                    <td>

                        <?php if ($user['role'] === 'admin'): ?>

                            <span class="badge admin">
                                Admin
                            </span>

                        <?php else: ?>

                            <span class="badge user">
                                User
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= $user['product_count'] ?>
                    </td>

                    <td>
                        <?= date('M d, Y', strtotime($user['created_at'])) ?>
                    </td>

                    <td>

                        <div class="actions">

                            <a
                                class="btn edit"
                                href="edit_user.php?id=<?= $user['id'] ?>">
                                Edit
                            </a>

                            <?php if ($user['id'] != $_SESSION['user_id']): ?>

                                <a
                                    class="btn delete"
                                    href="delete_user.php?id=<?= $user['id'] ?>"
                                    onclick="return confirm('Delete this user?')">
                                    Delete
                                </a>

                            <?php endif; ?>

                        </div>

                    </td>

                </tr>

            <?php endwhile; ?>

        </table>

    </div>

</body>

</html>