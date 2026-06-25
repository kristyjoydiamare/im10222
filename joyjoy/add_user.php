<?php
require_once 'config.php';
require_once 'auth.php';

requireAdmin();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password_raw = $_POST['password'];
    $role = $_POST['role'];

    if (empty($username) || empty($email) || empty($password_raw)) {

        $error = "All fields are required.";
    } else {

        $check = $conn->prepare("
            SELECT id
            FROM users
            WHERE username = ?
        ");

        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {

            $error = "Username already exists.";
        } else {

            $password_hash = password_hash(
                $password_raw,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare("
                INSERT INTO users
                (username, email, password_hash, role)
                VALUES (?, ?, ?, ?)
            ");

            if (!$stmt) {
                die("Database Error: " . $conn->error);
            }

            $stmt->bind_param(
                "ssss",
                $username,
                $email,
                $password_hash,
                $role
            );

            if ($stmt->execute()) {

                header("Location: users.php?success=1");
                exit();
            } else {

                $error = "Failed to add user.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add User</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ecd5e7;
            margin: 0;
        }

        .page-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
        }

        .form-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .error {
            background: #fee2e2;
            color: #dc2626;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #6366f1;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #4f46e5;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 12px;
            padding: 12px;
            background: #0f172a;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn-back:hover {
            background: #1e293b;
        }
    </style>
</head>

<body>

    <div class="page-container">

        <div class="form-card">

            <h2>Add User</h2>

            <?php if (!empty($error)): ?>
                <div class="error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Username</label>
                    <input
                        type="text"
                        name="username"
                        required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        required>
                </div>

                <div class="form-group">
                    <label>Role</label>

                    <select name="role">

                        <option value="user">
                            User
                        </option>

                        <option value="admin">
                            Admin
                        </option>

                    </select>
                </div>

                <button
                    type="submit"
                    class="btn-submit">

                    Add User

                </button>

                <a
                    href="users.php"
                    class="btn-back">

                    Back to Users

                </a>

            </form>

        </div>

    </div>

</body>

</html>