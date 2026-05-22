<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>

<style>

/* RESET */
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial;
}

/* BODY (SAME AS HOME PAGE THEME) */
body{
  color:#fff;
  background: linear-gradient(135deg,#0f172a,#1e293b,#0f766e,#4c1d95);
  background-size:300% 300%;
  animation: bgMove 12s ease infinite;
  min-height:100vh;
}

/* BACKGROUND ANIMATION */
@keyframes bgMove{
  0%{background-position:0% 50%}
  50%{background-position:100% 50%}
  100%{background-position:0% 50%}
}

/* NAV (OPTIONAL SAME STYLE) */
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
  box-shadow:0 5px 20px rgba(0,0,0,0.4);
}

nav ul{
  display:flex;
  list-style:none;
  gap:20px;
}

nav ul li a{
  color:#e5e5e5;
  text-decoration:none;
  transition:0.3s;
}

nav ul li a:hover{
  color:#38bdf8;
}

/* CONTACT SECTION */
.contact{
  min-height:100vh;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  padding:90px 6%;
}

/* TITLE */
.title{
  font-size:42px;
  margin-bottom:30px;
  color:#ffffff;
  text-shadow:0 5px 20px rgba(0,0,0,0.5);
}

/* FORM CARD (GLASS EFFECT LIKE HOME CARDS) */
.contact form{
  width:100%;
  max-width:650px;
  display:flex;
  flex-direction:column;
  gap:18px;

  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(12px);
  border:1px solid rgba(255,255,255,0.2);
  border-radius:18px;
  padding:30px;
  box-shadow:0 20px 40px rgba(0,0,0,0.4);
}

/* INPUTS */
.contact input,
.contact textarea{
  padding:15px;
  border-radius:12px;
  border:1px solid rgba(255,255,255,0.2);
  outline:none;
  font-size:15px;
  background: rgba(255,255,255,0.05);
  color:#fff;
  transition:0.3s;
}

/* PLACEHOLDER */
.contact input::placeholder,
.contact textarea::placeholder{
  color:#cbd5e1;
}

/* FOCUS */
.contact input:focus,
.contact textarea:focus{
  border-color:#38bdf8;
  box-shadow:0 0 10px rgba(56,189,248,0.4);
}

/* TEXTAREA */
.contact textarea{
  height:150px;
  resize:none;
}

/* BUTTON (MATCH HOME BUTTON STYLE) */
.contact-btn{
  padding:14px;
  border:none;
  border-radius:12px;
  cursor:pointer;
  font-size:16px;
  color:white;
  background:linear-gradient(135deg,#38bdf8,#a855f7);
  box-shadow:0 10px 25px rgba(56,189,248,0.3);
  transition:0.3s;
}

.contact-btn:hover{
  transform:translateY(-5px);
  box-shadow:0 15px 35px rgba(168,85,247,0.4);
}

/* RESPONSIVE */
@media(max-width:768px){
  .title{
    font-size:32px;
  }

  .contact form{
    padding:22px;
  }
}

</style>

</head>

<body>

<!-- OPTIONAL NAV (same as home) -->
<nav>
  <div style="color:#38bdf8;font-weight:bold;">StudentFlow</div>

<ul>
  <li><a href="index.php">Home</a></li>
  <li><a href="students.php">Students</a></li>
  <li><a href="about.php">About</a></li>
  <li><a href="contact.php">Contact</a></li>
</ul>
</nav>

<section class="contact">

  <h2 class="title">Contact Us</h2>

  <form id="contactForm">

    <input type="text" placeholder="Enter Student Name" required>
    <input type="email" placeholder="Enter Email Address" required>
    <input type="text" placeholder="Enter Roll Number" required>
    <textarea placeholder="Write Your Message"></textarea>

    <button type="submit" class="contact-btn">
      Send Message
    </button>

  </form>

</section>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e){
  e.preventDefault();
  alert("Message Sent Successfully!");
  this.reset();
});
</script>

</body>
</html>