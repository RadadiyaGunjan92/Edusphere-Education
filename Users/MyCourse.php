<?php
include_once("ProfileHeader.php");
include_once("../DB_Files/db.php");

$stu_email = $_SESSION['stu_email'];
?>

<style>

/* ❌ REMOVE: body, navbar, global css */

/* ================= PAGE WRAPPER ================= */
.page-wrapper{
    min-height:100vh;
    padding-top:110px; /* navbar space */
}

/* ================= CENTER ================= */
.main-content{
    width:100%;
    display:flex;
    justify-content:center;
    padding:20px;
}

/* ================= CARD ================= */
.card-ui{
    width:95%;
    max-width:1100px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    transition:0.3s;
}

.card-ui:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}

/* ================= GRID ================= */
.flex-box{
    display:grid;
    grid-template-columns:1.3fr 1fr;
    gap:25px;
    align-items:center;
}

/* ================= COURSE CARD ================= */
.course-card{
    background:white;
    padding:18px;
    border-radius:12px;
    margin-bottom:18px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    transition:0.3s;
}

.course-card:hover{
    transform:translateY(-5px);
}

.course-card img{
    width:120px;
    border-radius:10px;
}

/* ================= IMAGE ================= */
.image-box{
    display:flex;
    justify-content:center;
    align-items:center;
}

.page-img{
    width:100%;
    max-width:320px;
}

/* ================= BUTTON ================= */
.btn{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:8px 16px;
    border-radius:8px;
    font-weight:600;
    transition:0.3s;
    text-decoration:none;
}

.btn:hover{
    transform:scale(1.05);
}

/* ================= TITLE ================= */
.title-bar{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    padding:10px;
    border-radius:10px;
    text-align:center;
    font-weight:bold;
    margin-bottom:15px;
}

/* ================= MOBILE ================= */
@media(max-width:768px){
    .flex-box{
        grid-template-columns:1fr;
    }

    .page-img{
        max-width:220px;
    }
}

</style>

<!-- ================= WRAPPER ================= -->
<div class="page-wrapper">

<div class="main-content">

<div class="card-ui">

<div class="flex-box">

<!-- LEFT -->
<div>

<div class="title-bar">📚 My Courses 🚀</div>

<?php
$sql="SELECT co.order_id,c.course_id,c.course_name,c.course_duration,c.course_desc,c.course_img,c.course_author 
FROM courseorder AS co 
JOIN course AS c ON c.course_id=co.course_id 
WHERE co.stu_email='$stu_email'";

$result=$conn->query($sql);

if($result->num_rows>0){

while($row=$result->fetch_assoc()){
?>

<div class="course-card">

<div style="display:flex; gap:15px; align-items:center; flex-wrap:wrap;">

<img src="<?php echo $row['course_img']; ?>">

<div style="flex:1;">
    <h5><?php echo $row['course_name']; ?></h5>
    <p><b>Duration:</b> <?php echo $row['course_duration']; ?> Hours</p>
    <p><b>Instructor:</b> <?php echo $row['course_author']; ?></p>
</div>

<a href="WatchList.php?course_id=<?php echo $row['course_id']?>" class="btn">
    ▶ Watch
</a>

</div>

</div>

<?php } } else { ?>

<p style="text-align:center;">No Courses Found</p>

<?php } ?>

</div>

<!-- RIGHT -->
<div class="image-box">
    <img src="../Images/studentdashboard/course.svg" class="page-img">
</div>

</div>

</div>

</div>

</div>