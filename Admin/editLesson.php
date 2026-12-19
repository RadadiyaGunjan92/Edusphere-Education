<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

/* ================= UPDATE LESSON ================= */
$msg = "";

if (isset($_POST['reqUpdate'])) {

    if (
        empty($_POST['lesson_id']) ||
        empty($_POST['lesson_name']) ||
        empty($_POST['course_id']) ||
        empty($_POST['course_name']) ||
        empty($_POST['lesson_link'])
    ) {
        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';
    } else {

        $lid   = $_POST['lesson_id'];
        $lname = $_POST['lesson_name'];
        $cid   = $_POST['course_id'];
        $cname = $_POST['course_name'];
        $link  = $_POST['lesson_link'];

        $sql = "UPDATE lesson SET 
                lesson_name='$lname',
                lesson_link='$link',
                course_id='$cid',
                course_name='$cname'
                WHERE lesson_id='$lid'";

        if ($conn->query($sql)) {
            $msg = '<div class="alert alert-success text-center">✅ Updated Successfully</div>';
            echo "<script>setTimeout(()=>{window.location.href='Lesson.php';},500);</script>";
        } else {
            $msg = '<div class="alert alert-danger text-center">❌ Update Failed</div>';
        }
    }
}

/* ================= FETCH DATA ================= */
$row = [];

if (isset($_REQUEST['view']) && isset($_REQUEST['id'])) {

    $id = $_REQUEST['id'];

    $sql = "SELECT * FROM lesson WHERE lesson_id='$id'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
    }
}
?>
<?php include("back-button.php"); ?>


<!-- ================= STYLE (SAME COURSE THEME) ================= -->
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
}

/* CARD */
.card-box{
    background:white;
    width:100%;
    max-width:750px;
    padding:30px;
    border-radius:20px;
    box-shadow:0 18px 50px rgba(0,0,0,0.15);
    transition:0.3s;
}

.card-box:hover{
    transform:translateY(-5px);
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

<div class="card-box">

<div class="card-title">📘 Edit Lesson</div>

<?php echo $msg; ?>

<form method="POST">

<!-- LESSON ID -->
<div class="mb-3">
<label>Lesson ID</label>
<input type="text" name="lesson_id" class="form-control"
value="<?php echo $row['lesson_id'] ?? ''; ?>" readonly>
</div>

<!-- LESSON NAME -->
<div class="mb-3">
<label>Lesson Name</label>
<input type="text" name="lesson_name" class="form-control"
value="<?php echo $row['lesson_name'] ?? ''; ?>">
</div>

<!-- COURSE ID -->
<div class="mb-3">
<label>Course ID</label>
<input type="text" name="course_id" class="form-control"
value="<?php echo $row['course_id'] ?? ''; ?>" readonly>
</div>

<!-- COURSE NAME -->
<div class="mb-3">
<label>Course Name</label>
<input type="text" name="course_name" class="form-control"
value="<?php echo $row['course_name'] ?? ''; ?>" readonly>
</div>

<!-- LESSON LINK -->
<div class="mb-3">
<label>Lesson Link</label>
<input type="text" name="lesson_link" class="form-control"
value="<?php echo $row['lesson_link'] ?? ''; ?>">
</div>

<!-- BUTTON -->
<div class="text-center mt-3">

<button type="submit" name="reqUpdate" class="btn-theme">
🔄 Update
</button>

<a href="Lesson.php" class="btn btn-secondary ms-2">
Close
</a>

</div>

</form>

</div>

</div>

<?php include_once("Footer.php"); ?>