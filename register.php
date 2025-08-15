<?php
include 'db_portfolio.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $skills = $_POST['skills'] ?? '';
    $projects = $_POST['projects'] ?? '';
    $template = $_POST['template'] ?? 'template1';

    if (!$username || !$email || !$password) {
        $error = 'Please fill the required fields.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password, bio, skills, projects, template) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn_portfolio->prepare($sql);
        $stmt->bind_param('sssssss', $username, $email, $hash, $bio, $skills, $projects, $template);
        if ($stmt->execute()) {
            header('Location: login.php'); exit;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card mx-auto shadow" style="max-width:700px;">
    <div class="card-body">
      <h3 class="card-title text-center mb-4">Register</h3>
      <?php if($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
      <form method="post">
        <div class="row">
          <div class="col-md-6 mb-3"><input name="username" class="form-control" placeholder="Username" required></div>
          <div class="col-md-6 mb-3"><input name="email" type="email" class="form-control" placeholder="Email" required></div>
        </div>
        <div class="mb-3"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
        <div class="mb-3"><textarea name="bio" class="form-control" placeholder="Short bio"></textarea></div>
        <div class="mb-3"><input name="skills" class="form-control" placeholder="Skills (comma separated)"></div>
        <div class="mb-3"><textarea name="projects" class="form-control" placeholder="Projects description"></textarea></div>
        <div class="mb-3">
          <label class="form-label">Choose template</label>
          <select name="template" class="form-select">
            <option value="template1">Template 1</option>
            <option value="template2">Template 2</option>
            <option value="template3">Template 3</option>
            <option value="template4">Template 4</option>
            <option value="template5">Template 5</option>
          </select>
        </div>
        <button class="btn btn-success w-100" type="submit">Register</button>
        <p class="mt-3 text-center">Have an account? <a href="login.php">Login</a></p>
      </form>
    </div>
  </div>
</div>
</body>
</html>
