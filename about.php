<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About - Student Management System</title>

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
  line-height:1.6;
}

/* BACKGROUND ANIMATION */
@keyframes bgMove{
  0%{background-position:0% 50%}
  50%{background-position:100% 50%}
  100%{background-position:0% 50%}
}

/* NAVBAR */
nav{
  position:sticky;
  top:0;
  z-index:100;
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 30px;
  background:rgba(0,0,0,0.6);
  backdrop-filter:blur(10px);
  color:white;
}

nav h1{
  color:#38bdf8;
  font-size:20px;
}

nav ul{
  list-style:none;
  display:flex;
  gap:20px;
}

nav ul li a{
  color:#e5e7eb;
  text-decoration:none;
  transition:0.3s;
}

nav ul li a:hover{
  color:#facc15;
}

/* HERO */
.hero{
  text-align:center;
  padding:80px 20px 40px;
}

.hero h2{
  font-size:46px;
  color:#ffffff;
  text-shadow:0 5px 20px rgba(0,0,0,0.5);
}

.hero p{
  color:#d1d5db;
  font-size:18px;
  margin-top:10px;
}

/* SECTION */
.section{
  width:90%;
  max-width:1100px;
  margin:60px auto;
  display:flex;
  gap:40px;
  align-items:center;
}

/* TEXT */
.text{
  flex:1;
}

.text h3{
  color:#38bdf8;
  font-size:28px;
  margin-bottom:10px;
}

.text p{
  color:#e5e7eb;
  line-height:1.8;
}

/* IMAGE */
.image{
  flex:1;
}

.image img{
  width:100%;
  border-radius:15px;
  box-shadow:0 15px 30px rgba(0,0,0,0.4);
}

/* FEATURES */
.features{
  width:90%;
  max-width:1100px;
  margin:60px auto;
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
  gap:20px;
}

/* CARD */
.card{
  background:rgba(255,255,255,0.08);
  backdrop-filter:blur(10px);
  padding:25px;
  border-radius:15px;
  border:1px solid rgba(255,255,255,0.2);
  text-align:center;
  transition:0.3s;
}

.card:hover{
  transform:translateY(-10px);
  border-color:#38bdf8;
  box-shadow:0 10px 25px rgba(56,189,248,0.3);
}

.card h4{
  color:#facc15;
  margin-bottom:8px;
}

/* FOOTER */
footer{
  background:#0f172a;
  text-align:center;
  padding:20px;
  color:#cbd5e1;
  margin-top:50px;
}

/* RESPONSIVE */
@media(max-width:768px){

  nav{
    flex-direction:column;
    gap:10px;
    text-align:center;
  }

  nav ul{
    flex-direction:column;
    gap:10px;
  }

  .hero h2{
    font-size:32px;
  }

  .section{
    flex-direction:column;
    text-align:center;
  }

  .text h3{
    font-size:22px;
  }
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
  <h1>Student System</h1>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="students.php">Students</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
</nav>

<!-- HERO -->
<div class="hero">
  <h2>About Our System</h2>
  <p>Modern Student Management System built using PHP & MySQL</p>
</div>

<!-- SECTION 1 -->
<div class="section">

  <div class="text">
    <h3>What is this system?</h3>
    <p>
      This system helps manage student records efficiently.
      You can add, update, delete and search student data easily.
      It is designed for schools, colleges and universities to improve workflow.
    </p>
  </div>

  <div class="image">
    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644" alt="">
  </div>

</div>

<!-- FEATURES -->
<div class="features">

  <div class="card">
    <h4>Add Students</h4>
    <p>Create new records</p>
  </div>

  <div class="card">
    <h4>Edit Data</h4>
    <p>Update anytime</p>
  </div>

  <div class="card">
    <h4>Delete Records</h4>
    <p>Remove safely</p>
  </div>

  <div class="card">
    <h4>Search System</h4>
    <p>Find quickly</p>
  </div>

</div>

<!-- SECTION 2 -->
<div class="section">

  <div class="image">
    <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655" alt="">
  </div>

  <div class="text">
    <h3>Why use this system?</h3>
    <p>
      It improves efficiency, reduces manual work, and provides a modern digital system
      for managing student data in a clean and organized way.
    </p>
  </div>

</div>

<!-- FOOTER -->
<footer>
  © 2026 Student Management System | All Rights Reserved
</footer>

</body>
</html>