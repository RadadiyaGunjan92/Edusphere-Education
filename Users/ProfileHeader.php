<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include_once("../DB_Files/db.php");

if (!isset($_SESSION['stu_id'])) {
    header('Location:../index.php');
    exit;
}

$stu_email = $_SESSION['stu_email'];
$stu_img = "default.png";

if ($stu_email) {
    $sql = "SELECT stu_img FROM students WHERE stu_email='$stu_email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stu_img = $row['stu_img'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Panel</title>

<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="https://unicons.iconscout.com/release/v2.1.6/css/unicons.css">

<style>

/* ================= BODY ================= */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background: linear-gradient(135deg,#fff5f5,#fffaf0);
    padding-top:100px;
}

/* ================= NAVBAR ================= */
.navbar{
    background:#363636;
    height:100px;
    position:fixed;
    top:0;
    width:100%;
    z-index:1000;
    display:flex;
    align-items:center;
}

/* LEFT */
.nav-left{
    display:flex;
    flex-direction:column;
    padding-left:20px;
}

.brand-title{
    color:white;
    font-weight:bold;
}

/* BUTTON ROW */
.button-row{
    display:flex;
    gap:10px;
    margin-top:5px;
}

/* ================= BUTTONS ================= */
.menu-btn,
.back-btn{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:6px 12px;
    border-radius:8px;
    font-size:13px;
    cursor:pointer;
    transition:0.3s;
}

.back-btn{ display:none; }

.menu-btn:hover,
.back-btn:hover{
    transform:scale(1.05);
}

/* ================= SIDEBAR ================= */
.sidebar{
    position:fixed;
    top:100px;
    left:-230px;
    width:230px;
    height:calc(100vh - 100px);
    background:#1f2937;
    padding:15px;
    overflow-y:auto;
    transition:0.35s ease;
    z-index:999;
}

/* OPEN */
.sidebar.active{
    left:0;
}

/* LINKS */
.sidebar .nav-link{
    color:#cbd5e1;
    padding:12px;
    border-radius:8px;
    display:block;
    margin-bottom:6px;
    text-decoration:none;
    transition:0.3s;
}

.sidebar .nav-link:hover{
    background:linear-gradient(45deg,#ff7a00,#ffc107);
    color:white;
    transform:translateX(5px);
}

/* PROFILE IMAGE */
.profile-img{
    width:140px;
    height:140px;
    border-radius:50%;
    border:4px solid #ff7a00;
    display:block;
    margin:10px auto 20px;
}

/* ================= MAIN ================= */
.main-content{
    padding:25px;
}

/* ================= OPTIONAL DARK OVERLAY EFFECT ================= */
body.sidebar-open::before{
    content:"";
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.3);
    z-index:998;
}

/* MOBILE */
@media(max-width:768px){
    .sidebar{
        left:-230px;
    }
}

</style>

</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar">

    <div class="nav-left">

        <div class="brand-title">
            <h4>🎓 Edusphere <small>Student Panel 📖</small></h4>
        </div>

        <div class="button-row">

            <button class="menu-btn" id="menuBtn" onclick="toggleSidebar()">
                ☰ Menu
            </button>

            <button class="back-btn" id="backBtn" onclick="toggleSidebar()">
                ← Back
            </button>

        </div>

    </div>

</nav>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar" id="sidebar">

    <img src="<?php echo $stu_img ?>" class="profile-img">

    <a class="nav-link" href="Profile.php">👤 Profile</a>
    <a class="nav-link" href="MyCourse.php">📚 My Courses</a>
    <a class="nav-link" href="EnrollQuiz.php">🧠 Take Quiz</a>
    <a class="nav-link" href="Feedback.php">⭐ Feedback</a>
    <a class="nav-link" href="getCertificate.php">🎓 Certificate</a>
    <a class="nav-link" href="ChangePass.php">🔑 Change Password</a>
    <a class="nav-link" href="Logout.php">🚪 Logout</a>

</div>

<!-- ================= SCRIPT ================= -->
<script>

function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("active");
    document.body.classList.toggle("sidebar-open");

    let menuBtn = document.getElementById("menuBtn");
    let backBtn = document.getElementById("backBtn");

    if(document.getElementById("sidebar").classList.contains("active")){
        menuBtn.style.display = "none";
        backBtn.style.display = "inline-block";
    }else{
        menuBtn.style.display = "inline-block";
        backBtn.style.display = "none";
    }
}

</script>

</body>
</html>