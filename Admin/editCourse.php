<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

/* =========================
   UPDATE COURSE
========================= */
$msg = "";

if (isset($_POST['reqUpdate'])) {

    if (
        empty($_POST['course_name']) ||
        empty($_POST['course_desc']) ||
        empty($_POST['course_author']) ||
        empty($_POST['course_duration']) ||
        empty($_POST['course_price']) ||
        empty($_POST['course_lessons'])
    ) {
        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';
    } else {

        $cid = $_POST['course_id'];
        $cname = $_POST['course_name'];
        $cdesc = $_POST['course_desc'];
        $cauthor = $_POST['course_author'];
        $cduration = $_POST['course_duration'];
        $cprice = $_POST['course_price'];
        $clessons = $_POST['course_lessons'];

        $sql = "UPDATE course SET 
                course_name='$cname',
                course_desc='$cdesc',
                course_author='$cauthor',
                course_duration='$cduration',
                course_price='$cprice',
                course_lessons='$clessons'
                WHERE course_id='$cid'";

        if ($conn->query($sql)) {
            $msg = '<div class="alert alert-success text-center">✅ Updated Successfully</div>';
            echo "<script>setTimeout(()=>{window.location='Course.php';},500);</script>";
        } else {
            $msg = '<div class="alert alert-danger text-center">❌ Update Failed</div>';
        }
    }
}

/* =========================
   FETCH COURSE SAFELY
========================= */
$row = null;

if (isset($_REQUEST['view']) && isset($_REQUEST['id'])) {

    $id = $_REQUEST['id'];

    $sql = "SELECT * FROM course WHERE course_id='$id'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
    }
}
?>
<?php include("back-button.php"); ?>


<!-- =========================
   STYLE (COURSE THEME)
========================= -->
<style>

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#fff5f5,#fffaf0);
}

/* MAIN CENTER */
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
    text-align:center;
    border-radius:10px;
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

/* BUTTON */
.btn-theme{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:10px 20px;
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

<!-- =========================
   MAIN CONTENT
========================= -->
<div class="main-content">

<div class="card-box">

    <div class="card-title">📚 Edit Course Details</div>

    <?php echo $msg; ?>

    <form method="POST">

        <div class="mb-3">
            <label>Course ID</label>
            <input type="text" name="course_id" class="form-control"
            value="<?php echo $row['course_id'] ?? ''; ?>" readonly>
        </div>

        <div class="mb-3">
            <label>Course Name</label>
            <input type="text" name="course_name" class="form-control"
            value="<?php echo $row['course_name'] ?? ''; ?>">
        </div>

        <div class="mb-3">
            <label>Course Description</label>
            <input type="text" name="course_desc" class="form-control"
            value="<?php echo $row['course_desc'] ?? ''; ?>">
        </div>

        <div class="mb-3">
            <label>Author</label>
            <input type="text" name="course_author" class="form-control"
            value="<?php echo $row['course_author'] ?? ''; ?>">
        </div>

        <div class="mb-3">
            <label>Duration</label>
            <input type="text" name="course_duration" class="form-control"
            value="<?php echo $row['course_duration'] ?? ''; ?>">
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="text" name="course_price" class="form-control"
            value="<?php echo $row['course_price'] ?? ''; ?>">
        </div>

        <div class="mb-3">
            <label>Lessons</label>
            <input type="text" name="course_lessons" class="form-control"
            value="<?php echo $row['course_lessons'] ?? ''; ?>">
        </div>

        <!-- IMAGE -->
        <div class="mb-3 text-center">
            <label>Course Image</label><br>

            <img src="<?php echo $row['course_img'] ?? ''; ?>"
            style="height:250px;width:350px;border-radius:10px;"
            class="img-thumbnail">
        </div>

        <div class="text-center">
            <button type="submit" name="reqUpdate" class="btn-theme">
                🔄 Update
            </button>

            <a href="Course.php" class="btn btn-secondary ms-2">
                Close
            </a>
        </div>

    </form>

</div>

</div>

<?php include_once("Footer.php"); ?>