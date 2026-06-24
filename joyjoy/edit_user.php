<?php
require_once 'config.php';
require_once 'auth.php';

requireAdmin();

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    $stmt = $conn->prepare("
        UPDATE users
        SET username = ?, email = ?, role = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "sssi",
        $username,
        $email,
        $role,
        $id
    );

    $stmt->execute();

    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#ecd5e7;
            margin:0;
            padding:40px;
        }

        .container{
            max-width:500px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
        }

        h2{
            margin-top:0;
            text-align:center;
        }

        input, select{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:6px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:12px;
            background:#3b82f6;
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
            font-size:16px;
        }

        button:hover{
            background:#2563eb;
        }

        .back{
            display:block;
            text-align:center;
            margin-top:15px;
            text-decoration:none;
            color:#555;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Edit User</h2>

    <form method="POST">

        <input
            type="text"
            name="username"
            value="<?= htmlspecialchars($user['username']) ?>"
            required
        >

        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($user['email']) ?>"
            required
        >

        <select name="role" required>
            <option value="user"
                <?= $user['role'] === 'user' ? 'selected' : '' ?>>
                User
            </option>

            <option value="admin"
                <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                Admin
            </option>
        </select>

        <button type="submit">
            Update User
        </button>

    </form>

    <a href="users.php" class="back">
        ← Back to Users
    </a>

</div>

</body>
</html>