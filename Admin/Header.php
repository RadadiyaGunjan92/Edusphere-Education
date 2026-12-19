<?php 
session_start();
if (!isset($_SESSION['id'])) {
    header('Location:Index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Admin Panel</title>

<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="CSS/Header.css">
<link rel="stylesheet" href="admin-style.css">
<link rel="stylesheet" href="https://unicons.iconscout.com/release/v2.1.6/css/unicons.css">

<style>

/* ================= RESET ================= */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
}

/* ================= NAVBAR ================= */
.navbar{
    background:#363636;
    height:100px;
    position:fixed;
    width:100%;
    z-index:1000;
    display:flex;
    align-items:center;
}

/* LEFT SECTION */
.nav-left{
    display:flex;
    flex-direction:column;
    padding-left:20px;
}

.button-row{
    display:flex;
    gap:10px;
    align-items:center;
}

/* TITLE */
.brand-title{
    color:white;
    font-weight:bold;
    font-size:18px;
}

/* ================= BUTTONS ================= */
.menu-btn,
.back-btn{
    margin-top:5px;
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:6px 12px;
    border-radius:8px;
    font-size:13px;
    cursor:pointer;
    width:fit-content;
    transition:0.3s;
}

/* default state */
.back-btn{
    display:none;
}

/* ================= SIDEBAR ================= */
.sidebar{
    position:fixed;
    top:80px;
    left:-250px;
    width:230px;
    height:100vh;
    background:#1f2937;
    padding:15px;
    transition:0.3s ease;
    z-index:999;
    overflow-y:auto;
}

.sidebar.active{
    left:0;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    padding:10px;
    margin-bottom:6px;
    text-decoration:none;
    border-radius:8px;
}

.sidebar a:hover{
    background:linear-gradient(45deg,#ff7a00,#ffc107);
    color:white;
}

/* ================= MAIN CONTENT ================= */
.main-content{
    padding:100px 20px 20px;
}

/* FIX SHIFT ISSUE */
body.sidebar-open .main-content{
    margin-left:0 !important;
}

</style>

</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar">

    <div class="nav-left">

        <div class="brand-title">
        <h3>Edusphere <small>Admin Panel</small></h3>
    </div>

    <div class="button-row">

        <button class="menu-btn" id="menuBtn" onclick="openSidebar()">
            ☰ Menu
        </button>

        <button class="back-btn" id="backBtn" onclick="goBack()">
            ← Back
        </button>

    </div>

    </div>

</nav>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar" id="sidebar">

    <a href="Dashboard.php">🏠 Dashboard</a>
    <a href="Course.php">📚 Courses</a>
    <a href="Lesson.php">📘 Lessons</a>
    <a href="Students.php">👨‍🎓 Students</a>
    <a href="Exam.php">➕ Quiz Category</a>
    <a href="AddQuizz.php">🧠 Quiz</a>
    <a href="Result.php">📊 Results</a>
    <a href="AddCertificate.php">🎓 Certificate</a>
    <a href="Lectures.php">🎥 Lectures</a>
    <a href="Blog.php">📝 Blogs</a>
    <a href="SellReport.php">💰 Report</a>
    <a href="PaymentStatus.php">💳 Payment</a>
    <a href="Feedback.php">⭐ Feedback</a>
    <a href="Messages.php">📩 Messages</a>
    <a href="ChangePass.php">🔑 Change Password</a>
    <a href="Logout.php">🚪 Logout</a>

</div>

<script>

/* OPEN SIDEBAR */
function openSidebar(){
    document.getElementById("sidebar").classList.add("active");
    document.body.classList.add("sidebar-open");

    document.getElementById("menuBtn").style.display = "none";
    document.getElementById("backBtn").style.display = "inline-block";
}

/* CLOSE SIDEBAR */
function goBack(){
    document.getElementById("sidebar").classList.remove("active");
    document.body.classList.remove("sidebar-open");

    document.getElementById("menuBtn").style.display = "inline-block";
    document.getElementById("backBtn").style.display = "none";
}

</script>

</body>
</html>