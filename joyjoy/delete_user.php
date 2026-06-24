<?php
require_once 'config.php';
require_once 'auth.php';

requireAdmin();

$id = (int)$_GET['id'];

$conn->query("
    DELETE FROM users
    WHERE id = $id
");

header("Location: users.php");
exit;