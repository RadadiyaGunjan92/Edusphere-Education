<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";

if (isset($_REQUEST['courseSubmitBtn'])) {

    if (
        empty($_REQUEST['course_name']) ||
        empty($_REQUEST['course_desc']) ||
        empty($_REQUEST['course_author']) ||
        empty($_REQUEST['course_duration']) ||
        empty($_REQUEST['course_price']) ||
        empty($_REQUEST['course_lessons'])
    ) {
        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';
    } else {

        $course_name = mysqli_real_escape_string($conn, $_REQUEST['course_name']);
        $course_desc = mysqli_real_escape_string($conn, $_REQUEST['course_desc']);
        $course_author = mysqli_real_escape_string($conn, $_REQUEST['course_author']);
        $course_duration = $_REQUEST['course_duration'];
        $course_price = $_REQUEST['course_price'];
        $course_lessons = $_REQUEST['course_lessons'];

        $imgname = $_FILES['course_img']['name'];
        $tmp = $_FILES['course_img']['tmp_name'];

        $newname = "course_" . time() . "_" . $imgname;
        $path = '../Images/CourseImages/' . $newname;

        move_uploaded_file($tmp, $path);

        $sql = "INSERT INTO course(course_name, course_desc, course_author, course_img, course_duration, course_price, course_lessons) 
                VALUES ('$course_name','$course_desc','$course_author','$path','$course_duration','$course_price','$course_lessons')";

        if ($conn->query($sql)) {
            echo "<script>alert('✅ Course Added Successfully');window.location='Course.php';</script>";
        } else {
            $msg = '<div class="alert alert-danger text-center">❌ Course Add Failed</div>';
        }
    }
}
?>
<?php include("back-button.php"); ?>


<style>

/* ================= GLOBAL ================= */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#fff5f5,#fffaf0);
}

/* ================= CENTER WRAPPER ================= */
.main-content{
    width:100%;
    min-height:100vh;
    padding:100px 20px 30px;

    display:flex;
    justify-content:center;
    align-items:flex-start;

    margin-left:0 !important;
}

/* container */
.container-box{
    width:100%;
    max-width:900px;
}

/* ================= PREMIUM CARD ================= */
.card-box{
    background:#fff;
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

<div class="card-title">📚 Add New Course</div>

<?php echo $msg; ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Course Name</label>
<input type="text" name="course_name" class="form-control">
</div>

<div class="mb-3">
<label>Course Description</label>
<input type="text" name="course_desc" class="form-control">
</div>

<div class="mb-3">
<label>Lecture</label>
<select class="form-control" name="course_author">
    <option disabled selected>-- Select Lecture --</option>
    <?php
    $sql = "SELECT * FROM lectures";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        echo '<option value="'.$row['l_name'].'">'.$row['l_name'].'</option>';
    }
    ?>
</select>
</div>

<div class="mb-3">
<label>Duration</label>
<input type="number" name="course_duration" class="form-control">
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" name="course_price" class="form-control">
</div>

<div class="mb-3">
<label>Lessons</label>
<input type="number" name="course_lessons" class="form-control">
</div>

<div class="mb-4">
<label>Course Image</label>
<input type="file" name="course_img" class="form-control">
</div>

<div class="text-center">
<button class="btn-theme" name="courseSubmitBtn">🚀 Submit</button>
<a href="Course.php" class="btn btn-secondary">Cancel</a>
</div>

</form>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>