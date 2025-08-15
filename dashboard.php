<?php
session_start();
include 'db_portfolio.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$id = $_SESSION['user_id'];
$sql = "SELECT username, email, bio, skills, projects, template FROM users WHERE id = ? LIMIT 1";
$stmt = $conn_portfolio->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['template'])) {
    $newt = $_POST['template'];
    $u = $conn_portfolio->prepare('UPDATE users SET template = ? WHERE id = ?');
    $u->bind_param('si', $newt, $id);
    $u->execute();
    $_SESSION['template'] = $newt;
    header('Location: dashboard.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Welcome, <?php echo htmlspecialchars($user['username']); ?></h3>
    <div>
      <a class="btn btn-primary" href="preview.php" target="_blank">Preview Portfolio</a>
      <a class="btn btn-outline-secondary" href="logout.php">Logout</a>
    </div>
  </div>

  <div class="card mb-3"><div class="card-body">
    <h5>Profile</h5>
    <p><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p>
    <p><strong>Skills:</strong> <?php echo htmlspecialchars($user['skills']); ?></p>
    <p><strong>Projects:</strong><br><?php echo nl2br(htmlspecialchars($user['projects'])); ?></p>
  </div></div>

  <div class="card"><div class="card-body">
    <h5>Choose Template</h5>
    <form method="post" class="d-flex gap-2 align-items-center">
      <select name="template" class="form-select w-auto">
        <option value="template1"<?php if($user['template']=='template1') echo ' selected'; ?>>Template 1</option>
        <option value="template2"<?php if($user['template']=='template2') echo ' selected'; ?>>Template 2</option>
        <option value="template3"<?php if($user['template']=='template3') echo ' selected'; ?>>Template 3</option>
        <option value="template4"<?php if($user['template']=='template4') echo ' selected'; ?>>Template 4</option>
        <option value="template5"<?php if($user['template']=='template5') echo ' selected'; ?>>Template 5</option>
      </select>
      <button class="btn btn-success" type="submit">Save</button>
    </form>
  </div></div>
</div>
</body></html>
