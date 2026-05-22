<?php 
include "db.php";

// ADD STUDENT
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $course = $_POST['course'];

    $conn->query("INSERT INTO students(name, course) VALUES('$name','$course')");
}

// DELETE STUDENT
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background: linear-gradient(135deg,#0f172a,#1e293b,#0f766e,#4c1d95);
    background-size:300% 300%;
    animation:bgMove 12s ease infinite;
    color:white;
}

/* BACKGROUND ANIMATION */
@keyframes bgMove{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* HEADER */
header{
    position:sticky;
    top:0;
    z-index:100;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 25px;
    background:rgba(0,0,0,0.6);
    backdrop-filter: blur(10px);
    box-shadow:0 5px 20px rgba(0,0,0,0.4);
}

header h2{
    color:#38bdf8;
    font-size:20px;
}

header a{
    color:#facc15;
    text-decoration:none;
}

/* CONTAINER */
.container{
    width:90%;
    max-width:1100px;
    margin:30px auto;
}

/* FORM */
form{
    background:rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    padding:20px;
    border-radius:15px;
    border:1px solid rgba(255,255,255,0.2);
    margin-bottom:20px;
}

/* TITLE */
form h3{
    color:#38bdf8;
    margin-bottom:10px;
}

/* INPUT */
input{
    padding:12px;
    margin:8px 5px;
    width:45%;
    min-width:200px;
    border-radius:10px;
    border:none;
    outline:none;
    background:#0f172a;
    color:white;
}

input:focus{
    box-shadow:0 0 10px #38bdf8;
}

/* BUTTON */
button{
    padding:12px 18px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    background:linear-gradient(135deg,#38bdf8,#a855f7);
    color:white;
    transition:0.3s;
}

button:hover{
    transform:translateY(-3px) scale(1.05);
}

/* SEARCH */
.search-box input{
    width:60%;
}

/* TABLE WRAPPER */
.table-wrapper{
    overflow-x:auto;
    margin-top:20px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    min-width:600px;
    background:rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    border-radius:15px;
    overflow:hidden;
}

/* HEAD */
th{
    background:rgba(56,189,248,0.3);
    padding:12px;
    text-align:left;
    color:white;
}

/* DATA */
td{
    padding:12px;
    border-bottom:1px solid rgba(255,255,255,0.1);
    color:#e5e7eb;
}

/* ROW HOVER */
tr:hover{
    background:rgba(168,85,247,0.2);
}

/* LINKS */
a{
    color:#38bdf8;
    margin-right:10px;
    text-decoration:none;
    font-weight:bold;
}

a:hover{
    color:#facc15;
}

/* RESPONSIVE */
@media(max-width:768px){

    input{
        width:100%;
        margin:6px 0;
    }

    button{
        width:100%;
        margin-top:10px;
    }

    header{
        flex-direction:column;
        gap:10px;
        text-align:center;
    }

    table{
        min-width:700px;
    }
}

</style>

</head>

<body>

<header>
  <h2>Student Management System</h2>
  <a href="index.php">Home</a>
</header>

<div class="container">

<!-- ADD -->
<form method="POST">
    <h3>Add Student</h3>
    <input type="text" name="name" placeholder="Student Name" required>
    <input type="text" name="course" placeholder="Course" required>
    <button name="add">Add Student</button>
</form>

<!-- SEARCH -->
<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Search student...">
    <button type="submit">Search</button>
</form>

<!-- TABLE -->
<div class="table-wrapper">

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $query = "SELECT * FROM students 
              WHERE name LIKE '%$search%' 
              OR course LIKE '%$search%'";
}else{
    $query = "SELECT * FROM students";
}

$result = $conn->query($query);

while($row = $result->fetch_assoc()){
?>

<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['course'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
        <a href="?delete=<?= $row['id'] ?>">Delete</a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>