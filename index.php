<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Management System</title>

<style>

/* RESET */
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial;
}

body{
  color:#1f2937;
  background: linear-gradient(135deg,#0f172a,#1e293b,#0f766e,#4c1d95);
  background-size:300% 300%;
  animation: bgMove 12s ease infinite;
  overflow-x:hidden;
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
  padding:15px 40px;
  background: rgba(10,10,10,0.6);
  backdrop-filter: blur(10px);
  color:white;
  box-shadow:0 5px 20px rgba(0,0,0,0.4);
}

/* LOGO BRAND */
.brand{
  display:flex;
  align-items:center;
  gap:10px;
  font-weight:800;
  font-size:18px;
  color:#38bdf8;
  letter-spacing:1px;
}

.brand span{
  color:#facc15;
}

/* NAV LINKS */
nav ul{
  display:flex;
  list-style:none;
  gap:25px;
}

nav ul li a{
  text-decoration:none;
  color:#e5e5e5;
  transition:0.3s;
  font-weight:500;
}

nav ul li a:hover{
  color:#38bdf8;
}

/* HERO */
.hero{
  display:flex;
  min-height:85vh;
  align-items:center;
  justify-content:space-between;
  padding:80px 8%;
  gap:40px;
  flex-wrap:wrap;
}

/* LEFT */
.hero .content{
  flex:1;
}

.hero h2{
  font-size:54px;
  color:#ffffff;
  text-shadow:0 5px 20px rgba(0,0,0,0.5);
}

.hero p{
  margin-top:15px;
  font-size:18px;
  color:#d1d5db;
  max-width:500px;
  line-height:1.7;
}

/* BUTTON */
.btn{
  margin-top:25px;
  padding:14px 30px;
  border:none;
  border-radius:12px;
  cursor:pointer;
  color:white;
  font-size:16px;
  background:linear-gradient(135deg,#38bdf8,#a855f7);
  box-shadow:0 10px 25px rgba(56,189,248,0.3);
  transition:0.3s;
  display:inline-block;
  text-decoration:none;
}

.btn:hover{
  transform:translateY(-5px) scale(1.05);
  box-shadow:0 15px 35px rgba(168,85,247,0.4);
}

/* IMAGE */
.hero .image{
  flex:1;
  min-height:450px;
  background:url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f') center/cover no-repeat;
  border-radius:20px;
  position:relative;
  box-shadow:0 20px 40px rgba(0,0,0,0.4);
}

/* OVERLAY */
.hero .image::before{
  content:"";
  position:absolute;
  inset:0;
  border-radius:20px;
  background:linear-gradient(120deg,rgba(56,189,248,0.3),rgba(168,85,247,0.3));
}

/* STATS */
.stats{
  display:flex;
  justify-content:center;
  gap:30px;
  padding:60px 20px;
  flex-wrap:wrap;
}

.stat-box{
  width:220px;
  padding:25px;
  text-align:center;
  border-radius:15px;
  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(10px);
  border:1px solid rgba(255,255,255,0.2);
  transition:0.3s;
  color:white;
}

.stat-box:hover{
  transform:translateY(-10px);
  border-color:#38bdf8;
}

/* FEATURES */
.features{
  text-align:center;
  padding:70px 20px;
  color:white;
}

.feature-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));
  gap:25px;
  max-width:1000px;
  margin:auto;
}

.card{
  padding:30px;
  border-radius:15px;
  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(10px);
  border:1px solid rgba(255,255,255,0.2);
  transition:0.3s;
  color:white;
}

.card:hover{
  transform:translateY(-10px);
  border-color:#a855f7;
}

/* FOOTER */
footer{
  text-align:center;
  padding:20px;
  background:#0f172a;
  color:#dcdcdc;
  margin-top:30px;
}

/* RESPONSIVE */
@media(max-width:768px){
  .hero{
    flex-direction:column;
    text-align:center;
  }

  .hero h2{
    font-size:36px;
  }

  nav{
    flex-direction:column;
    gap:10px;
  }
}

</style>

</head>

<body>

<nav>

<div class="brand">
<svg width="40" height="40" viewBox="0 0 24 24" fill="none">
  <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z" fill="#38bdf8"/>
</svg>

<span>StudentFlow</span>
</div>

<ul>
  <li><a href="index.php">Home</a></li>
  <li><a href="students.php">Students</a></li>
  <li><a href="about.php">About</a></li>
  <li><a href="contact.php">Contact</a></li>
</ul>

</nav>

<!-- HERO -->
<div class="hero">

  <div class="content">
    <h2>Manage Students Smartly</h2>
    <p>
      A modern, fast and professional Student Management System
      with beautiful UI and advanced experience.
    </p>

    <a href="students.php" class="btn">Get Started</a>
  </div>

  <div class="image"></div>

</div>

<!-- STATS -->
<div class="stats">

  <div class="stat-box">
    <h3>100+</h3>
    <p>Students</p>
  </div>

  <div class="stat-box">
    <h3>10+</h3>
    <p>Courses</p>
  </div>

  <div class="stat-box">
    <h3>24/7</h3>
    <p>Access</p>
  </div>

</div>

<!-- FEATURES -->
<div class="features">

  <h2>Features</h2>

  <div class="feature-grid">

    <div class="card">
      <h3>Simple UI</h3>
    </div>

    <div class="card">
      <h3>Fast System</h3>
    </div>

    <div class="card">
      <h3>Secure Data</h3>
    </div>

  </div>
</div>

<footer>
© 2026 Student Management System
</footer>

</body>
</html>