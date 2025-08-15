<?php
session_start();
include 'db_portfolio.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$id = $_SESSION['user_id'];
$sql = "SELECT username, bio, skills, projects, template FROM users WHERE id = ? LIMIT 1";
$stmt = $conn_portfolio->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$tpl = basename($user['template']);
$path = __DIR__ . '/templates/' . $tpl . '.php';
if (file_exists($path)) {
    include $path;
} else {
    echo 'Template not found.';
}
?>
