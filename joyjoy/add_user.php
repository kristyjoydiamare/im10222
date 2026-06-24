<?php
require_once 'config.php';
require_once 'auth.php';

requireAdmin();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("
        INSERT INTO users(username,email,password,role)
        VALUES(?,?,?,?)
    ");

    $stmt->bind_param(
        "ssss",
        $username,
        $email,
        $password,
        $role
    );

    $stmt->execute();

    header("Location: users.php");
    exit;
}
?>

<form method="POST">
    <h2>Add User</h2>

    <input name="username" placeholder="Username" required><br><br>

    <input type="email"
           name="email"
           placeholder="Email"
           required><br><br>

    <input type="password"
           name="password"
           placeholder="Password"
           required><br><br>

    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>

    <br><br>

    <button>Add User</button>
</form>