<?php
session_start();
include_once("../DB_Files/db.php");

if (!isset($_SESSION['stu_id'])) {
    header('Location:../Home.php');
    exit();
}

if (!isset($_GET['course_id'])) {
    echo "Invalid request";
    exit();
}

$stu_email = $_SESSION['stu_email'];
$course_id = $_GET['course_id'];

// FETCH COURSE
$sql = "SELECT * FROM course WHERE course_id='$course_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $course = $result->fetch_assoc();
} else {
    echo "Course not found";
    exit();
}

// FIRST LESSON FETCH
$sql = "SELECT * FROM lesson WHERE course_id='$course_id' LIMIT 1";
$result = $conn->query($sql);

$firstLink = "";
$firstTheory = "";

if ($result->num_rows > 0) {
    $lesson = $result->fetch_assoc();

    $firstLink = $lesson['lesson_link'];
    $firstTheory = $lesson['lesson_theory'];

    // AUTO COMPLETE FIRST LESSON
    mysqli_query($conn,"
    INSERT INTO lesson_progress(stu_email, lesson_id, status)
    VALUES('$stu_email','".$lesson['lesson_id']."','completed')
    ON DUPLICATE KEY UPDATE status='completed'
    ");
}
?>

<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

<style>

/* HEADER */
.header-box{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    padding:20px;
    color:white;
    text-align:center;
}

/* CENTER WRAPPER */
.main-content{
    display:flex;
    justify-content:center;
    padding:30px 15px;
}

/* CARD */
.card-ui{
    width:100%;
    max-width:1000px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
}

/* VIDEO */
iframe{
    border-radius:12px;
}

/* THEORY */
.theory-box{
    background:#f8f9fa;
    padding:20px;
    border-radius:12px;
    margin-top:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* BUTTON */
.gradient-btn{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00);
    border:none;
    color:white;
    padding:10px 20px;
    border-radius:8px;
    text-decoration:none;
    display:inline-block;
}

.gradient-btn:hover{
    background:linear-gradient(45deg,#ff7a00,#ffc107);
}

/* MOBILE */
@media(max-width:768px){
    iframe{
        height:250px;
    }
}

</style>

<title>Edusphere Education</title>

<!-- HEADER -->
<div class="header-box">
    <h4>📚 <?php echo $course['course_name']; ?></h4>
    <a href="WatchList.php?course_id=<?php echo $course_id; ?>" class="gradient-btn mt-2">⬅ Back</a>
</div>

<!-- MAIN -->
<div class="main-content">

<div class="card-ui">

<!-- VIDEO -->
<iframe width="100%" height="400"
src="https://www.youtube.com/embed/<?php echo $firstLink; ?>"
allowfullscreen></iframe>

<!-- THEORY -->
<div class="theory-box">
    <h5>📖 Lesson Theory</h5>
    <p><?php echo nl2br($firstTheory); ?></p>
</div>

<!-- DESCRIPTION -->
<br>
<h5>📌 Course Description</h5>
<p><?php echo $course['course_desc']; ?></p>

<!-- FINISH BUTTON -->
<div class="text-center mt-4">
    <a href="WatchList.php?course_id=<?php echo $course_id; ?>" 
    class="gradient-btn">Finish</a>
</div>

</div>

</div>