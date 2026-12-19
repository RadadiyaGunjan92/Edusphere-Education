<?php
session_start();
include_once("../DB_Files/db.php");
include_once("ProfileHeader.php");

if (!isset($_SESSION['stu_id'])) {
    header('Location:../Home.php');
}

$stu_email = $_SESSION['stu_email'];

if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];

    $sql = "SELECT * FROM course WHERE course_id='$course_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}
?>

<style>

/* ❌ Navbar / body override nai karvu */

/* ================= PAGE WRAPPER ================= */
.page-wrapper{
    min-height:100vh;
    padding-top:110px;
}

/* ================= CENTER ================= */
.main-content{
    display:flex;
    justify-content:center;
    padding:20px;
}

/* ================= MAIN CARD ================= */
.card-ui{
    width:95%;
    max-width:1100px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    transition:0.3s;
}

/* hover */
.card-ui:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}

/* ================= TITLE ================= */
.title-bar{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    padding:10px;
    border-radius:10px;
    text-align:center;
    font-weight:bold;
    margin-bottom:20px;
}

/* ================= LESSON CARD ================= */
.lesson-card{
    background:white;
    padding:18px;
    border-radius:12px;
    margin-bottom:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    transition:0.3s;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

.lesson-card:hover{
    transform:translateY(-5px);
}

/* ================= STATUS ================= */
.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
}

.completed{
    background:#28a745;
    color:white;
}

.pending{
    background:#dc3545;
    color:white;
}

/* ================= BUTTON ================= */
.gradient-btn{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:8px 16px;
    border-radius:8px;
    font-weight:600;
    transition:0.3s;
    text-decoration:none;
}

.gradient-btn:hover{
    transform:scale(1.05);
}

/* ================= MOBILE ================= */
@media(max-width:768px){

    .lesson-card{
        flex-direction:column;
        align-items:flex-start;
        gap:10px;
    }

    .card-ui{
        width:95%;
    }
}

</style>

<div class="page-wrapper">

<div class="main-content">

<div class="card-ui">

<!-- TITLE -->
<div class="title-bar">
    📚 <?php echo $row['course_name']; ?> - Lessons
</div>

<?php
$sql = "SELECT * FROM lesson WHERE course_id='$course_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    while ($lesson = $result->fetch_assoc()) {

        $lesson_id = $lesson['lesson_id'];

        // STATUS CHECK
        $status = "pending";

        $check = mysqli_query($conn,"SELECT * FROM lesson_progress 
        WHERE stu_email='$stu_email' AND lesson_id='$lesson_id'");

        if(mysqli_num_rows($check) > 0){
            $row2 = mysqli_fetch_assoc($check);
            $status = $row2['status'];
        }

        echo '<div class="lesson-card">';

        echo '<div><b>'.$lesson['lesson_name'].'</b></div>';

        echo '<div style="display:flex; gap:10px;">';

        // STATUS
        if($status == "completed"){
            echo '<span class="status completed">Completed</span>';
        }else{
            echo '<span class="status pending">Pending</span>';
        }

        // VIEW BUTTON
        echo '<a href="WatchCourse.php?course_id='.$course_id.'" 
        class="gradient-btn">▶ View</a>';

        echo '</div>';

        echo '</div>';
    }

}else{
    echo "<p class='text-center'>No Lessons Found ❌</p>";
}
?>

</div>

</div>

</div>