<?php
include "db.php";

$id = $_GET['id'];

$data = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $data->fetch_assoc();

if(isset($_POST['update'])){

  $name = $_POST['name'];
  $email = $_POST['email'];
  $course = $_POST['course'];

  $conn->query("UPDATE students SET 
    name='$name',
    email='$email',
    course='$course'
    WHERE id=$id
  ");

  header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>

<style>
body{
  font-family:Arial;
  background:#0f172a;
  color:white;
  padding:20px;
}

.box{
  max-width:500px;
  margin:auto;
  background:#1e293b;
  padding:20px;
  border-radius:10px;
}

input{
  width:100%;
  padding:10px;
  margin:10px 0;
}

button{
  padding:10px;
  background:#38bdf8;
  border:none;
  color:white;
}
</style>
</head>

<body>

<div class="box">

<h2>Edit Student</h2>

<form method="POST">

<input type="text" name="name" value="<?php echo $row['name']; ?>">
<input type="email" name="email" value="<?php echo $row['email']; ?>">
<input type="text" name="course" value="<?php echo $row['course']; ?>">

<button name="update">Update</button>

</form>

</div>

</body>
</html>