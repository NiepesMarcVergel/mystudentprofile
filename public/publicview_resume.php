<?php
require 'db_connect.php';
if (empty($_GET['id'])) { die("Resume ID required."); }

$stmt = $pdo->prepare("SELECT * FROM resumes WHERE id = :id");
$stmt->execute(['id' => $_GET['id']]);
$resume = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$resume) die("Resume not found.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($resume['full_name']); ?> - Public Resume</title>
<style>
body{font-family:Arial;background:#f4f6f8;margin:40px;}
.container{max-width:900px;margin:auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
</style>
</head>
<body>
<div class="container">
  <h1><?= htmlspecialchars($resume['full_name']); ?></h1>
  <p><strong>Location:</strong> <?= htmlspecialchars($resume['location']); ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($resume['email']); ?> |
     <strong>Phone:</strong> <?= htmlspecialchars($resume['phone']); ?></p>
  <p><strong>GitHub:</strong> <a href="<?= htmlspecialchars($resume['github']); ?>" target="_blank"><?= htmlspecialchars($resume['github']); ?></a></p>
  <p><strong>LinkedIn:</strong> <a href="<?= htmlspecialchars($resume['linkedin']); ?>" target="_blank"><?= htmlspecialchars($resume['linkedin']); ?></a></p>

  <h3>Career Objective</h3>
  <p><?= nl2br(htmlspecialchars($resume['career_objective'])); ?></p>

  <h3>Education</h3>
  <p><?= nl2br(htmlspecialchars($resume['education'])); ?></p>

  <h3>Technical Skills</h3>
  <p><?= nl2br(htmlspecialchars($resume['technical_skills'])); ?></p>

  <h3>Projects</h3>
  <p><?= nl2br(htmlspecialchars($resume['projects'])); ?></p>

  <h3>Certificates</h3>
    <p><?= nl2br(htmlspecialchars($resume['certificates'])); ?></p>

    <h3>Organizations</h3>
    <p><?= nl2br(htmlspecialchars($resume['organizations'])); ?></p>

</div>
</body>
</html>
