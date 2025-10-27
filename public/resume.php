<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM resumes WHERE user_id = :id");
$stmt->execute(['id' => $user_id]);
$resume = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Resume</title>
<style>
body {font-family:Arial;background:#f4f6f8;margin:40px;}
.container {max-width:900px;margin:auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
a.button {padding:10px 20px;color:#fff;border-radius:5px;text-decoration:none;margin-right:10px;}
.edit{background:#27ae60;} .logout{background:#e74c3c;}
</style>
</head>
<body>
<div class="container">
  <h1><?= htmlspecialchars($resume['full_name'] ?? 'No Resume Found'); ?></h1>
  <p><strong>Location:</strong> <?= htmlspecialchars($resume['location'] ?? ''); ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($resume['email'] ?? ''); ?> |
     <strong>Phone:</strong> <?= htmlspecialchars($resume['phone'] ?? ''); ?></p>
  <p><strong>GitHub:</strong> <a href="<?= htmlspecialchars($resume['github']); ?>" target="_blank"><?= htmlspecialchars($resume['github']); ?></a></p>
  <p><strong>LinkedIn:</strong> <a href="<?= htmlspecialchars($resume['linkedin']); ?>" target="_blank"><?= htmlspecialchars($resume['linkedin']); ?></a></p>

  <h3>Career Objective</h3>
  <p><?= nl2br(htmlspecialchars($resume['career_objective'] ?? '')); ?></p>

  <h3>Education</h3>
  <p><?= nl2br(htmlspecialchars($resume['education'] ?? '')); ?></p>

  <h3>Technical Skills</h3>
  <p><?= nl2br(htmlspecialchars($resume['technical_skills'] ?? '')); ?></p>

  <h3>Projects</h3>
  <p><?= nl2br(htmlspecialchars($resume['projects'] ?? '')); ?></p>

  <h3>Certificates</h3>
  <p><?= nl2br(htmlspecialchars($resume['certificates'] ?? '')); ?></p>

  <h3>Organizations</h3>
  <p><?= nl2br(htmlspecialchars($resume['organizations'] ?? '')); ?></p>


  <div style="margin-top:30px;">
    <a class="button edit" href="edit_resume.php">Edit Resume</a>
    <a class="button logout" href="logout.php">Logout</a>
    <a href="publicview_resume.php?id=<?= $resume['id']; ?>">View Public Link</a>
  </div>
</div>
</body>
</html>
