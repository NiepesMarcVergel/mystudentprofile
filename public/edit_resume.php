<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM resumes WHERE user_id = :id");
$stmt->execute(['id' => $user_id]);
$resume = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fields = ['full_name','location','email','phone','github','linkedin','career_objective','education','technical_skills','projects','certificates','organizations'];
    foreach ($fields as $f) {
        if (empty($_POST[$f])) $error = "All fields are required.";
    }

    if (empty($error)) {
        if ($resume) {
            $sql = "UPDATE resumes SET full_name=:full_name, location=:location, email=:email, phone=:phone, github=:github,
                    linkedin=:linkedin, career_objective=:career_objective, education=:education, technical_skills=:technical_skills,
                    projects=:projects, certificates=:certificates, organizations=:organizations WHERE user_id=:user_id";
        } else {
            $sql = "INSERT INTO resumes (user_id, full_name, location, email, phone, github, linkedin, career_objective, education, technical_skills, projects, certificates, organizations)
                    VALUES (:user_id, :full_name, :location, :email, :phone, :github, :linkedin, :career_objective, :education, :technical_skills, :projects, :certificates, :organizations)";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
          'user_id' => $user_id,
          'full_name' => $_POST['full_name'],
          'location' => $_POST['location'],
          'email' => $_POST['email'],
          'phone' => $_POST['phone'],
          'github' => $_POST['github'],
          'linkedin' => $_POST['linkedin'],
          'career_objective' => $_POST['career_objective'],
          'education' => $_POST['education'],
          'technical_skills' => $_POST['technical_skills'],
          'projects' => $_POST['projects'],
          'certificates' => $_POST['certificates'],
          'organizations' => $_POST['organizations']
      ]);


        header("Location: resume.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Resume</title>
<style>
body {
  font-family: Arial;
  background: #f4f6f8;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  min-height: 100vh;
  margin: 0;
  padding-top: 40px;
  overflow-y: auto;
}
.form-box{background:#fff;padding:40px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);width:500px;}
input,textarea{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:5px;}
button{background:#3498db;color:white;border:none;padding:10px 20px;border-radius:5px;cursor:pointer;}
button:hover{background:#2980b9;}
.error{color:red;}
</style>
</head>
<body>
<div class="form-box">
<h2>Edit Resume</h2>
<form method="POST">
<?php
function val($x){return htmlspecialchars($x ?? '');}
?>
<label>Full Name</label>
<input type="text" name="full_name" value="<?=val($resume['full_name']);?>" required>
<label>Location</label>
<input type="text" name="location" value="<?=val($resume['location']);?>" required>
<label>Email</label>
<input type="email" name="email" value="<?=val($resume['email']);?>" required>
<label>Phone</label>
<input type="text" name="phone" value="<?=val($resume['phone']);?>" required>
<label>GitHub URL</label>
<input type="url" name="github" value="<?=val($resume['github']);?>" required>
<label>LinkedIn URL</label>
<input type="url" name="linkedin" value="<?=val($resume['linkedin']);?>" required>
<label>Career Objective</label>
<textarea name="career_objective" rows="3" required><?=val($resume['career_objective']);?></textarea>
<label>Education</label>
<textarea name="education" rows="3" required><?=val($resume['education']);?></textarea>
<label>Technical Skills</label>
<textarea name="technical_skills" rows="3" required><?=val($resume['technical_skills']);?></textarea>
<label>Projects</label>
<textarea name="projects" rows="3" required><?=val($resume['projects']);?></textarea>
<label>Certificates</label>
<textarea name="certificates" rows="3" required><?=val($resume['certificates']);?></textarea>
<label>Organizations</label>
<textarea name="organizations" rows="3" required><?=val($resume['organizations']);?></textarea>
<button type="submit">Save Changes</button>
</form>
<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
<a href="resume.php">← Back</a>
</div>
</body>
</html>
