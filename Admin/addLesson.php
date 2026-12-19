<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";

if (isset($_POST['lessonSubmitBtn'])) {

    if (
        empty($_POST['lesson_name']) ||
        empty($_POST['course_id']) ||
        empty($_POST['course_name']) ||
        empty($_POST['lesson_link'])
    ) {
        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';
    } else {

        $lesson_name = mysqli_real_escape_string($conn, $_POST['lesson_name']);
        $course_id   = $_POST['course_id'];
        $course_name = $_POST['course_name'];
        $lesson_link = $_POST['lesson_link'];

        $sql = "INSERT INTO lesson(lesson_name, lesson_link, course_id, course_name)
                VALUES ('$lesson_name','$lesson_link','$course_id','$course_name')";

        if ($conn->query($sql)) {
            echo "<script>alert('✅ Lesson Added Successfully');window.location='Lesson.php';</script>";
        } else {
            $msg = '<div class="alert alert-danger text-center">❌ Lesson Add Failed</div>';
        }
    }
}
?>
<?php include("back-button.php"); ?>


<!-- ================= STYLE ================= -->
<style>

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#fff5f5,#fffaf0);
}

/* CENTER WRAPPER */
.main-content{
    width:100%;
    min-height:100vh;
    padding:100px 20px;

    display:flex;
    justify-content:center;
    align-items:flex-start;

    margin-left:0 !important;
    box-sizing:border-box;
}

/* CONTAINER */
.container-box{
    width:100%;
    max-width:850px;
}

/* PREMIUM CARD */
.card-box{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 18px 50px rgba(0,0,0,0.15);
    transition:0.3s;
}

.card-box:hover{
    transform:translateY(-6px);
}

/* TITLE */
.card-title{
    background:linear-gradient(45deg,#ff3b3b,#ff9800,#ffc107);
    color:white;
    padding:12px;
    border-radius:10px;
    text-align:center;
    font-weight:bold;
    margin-bottom:20px;
}

/* INPUT */
.form-control{
    border-radius:10px;
    padding:10px;
}

.form-control:focus{
    border-color:#ff9800;
    box-shadow:0 0 8px rgba(255,152,0,0.4);
}

/* LABEL */
label{
    font-weight:600;
}

/* BUTTON */
.btn-theme{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:10px 18px;
    border-radius:10px;
    font-weight:600;
    transition:0.3s;
}

.btn-theme:hover{
    transform:scale(1.05);
}

/* SIDEBAR SAFE */
body.sidebar-open .main-content{
    margin-left:0 !important;
}

</style>

<!-- ================= MAIN ================= -->
<div class="main-content">

<div class="container-box">

<div class="card-box">

<div class="card-title">📘 Add New Lesson</div>

<?php echo $msg; ?>

<form method="POST">

<!-- COURSE ID -->
<div class="mb-3">
<label>Course ID</label>
<input type="text" name="course_id" class="form-control"
value="<?php echo $_SESSION['course_id'] ?? ''; ?>" readonly>
</div>

<!-- COURSE NAME -->
<div class="mb-3">
<label>Course Name</label>
<input type="text" name="course_name" class="form-control"
value="<?php echo $_SESSION['course_name'] ?? ''; ?>" readonly>
</div>

<!-- LESSON NAME -->
<div class="mb-3">
<label>Lesson Name</label>
<input type="text" name="lesson_name" class="form-control"
placeholder="Enter Lesson Name">
</div>

<!-- LESSON LINK -->
<div class="mb-4">
<label>Lesson Link</label>
<input type="text" name="lesson_link" class="form-control"
placeholder="YouTube Video Link / ID">
</div>

<!-- BUTTON -->
<div class="text-center">

<button class="btn-theme" name="lessonSubmitBtn">
🚀 Submit
</button>

<a href="Lesson.php" class="btn btn-secondary ms-2">
Cancel
</a>

</div>

</form>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>