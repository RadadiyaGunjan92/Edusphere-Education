<?php
include_once("Header.php");
include_once("../DB_Files/db.php");
?>
<?php include("back-button.php"); ?>


<style>

/* =========================
   GLOBAL PAGE FIX
========================= */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#fff5f5,#fffaf0);
}

/* =========================
   MAIN CENTER WRAPPER
========================= */
.main-content{
    width:100%;
    min-height:100vh;
    padding:100px 20px 30px;

    display:flex;
    justify-content:center;
    align-items:flex-start;

    margin-left:0 !important;   /* sidebar open effect NO SHIFT */
}

/* container */
.container-box{
    width:100%;
    max-width:1100px;
}

/* =========================
   SEARCH BOX CARD STYLE
========================= */
.search-card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
    margin-bottom:25px;
    transition:0.3s;
}

.search-card:hover{
    transform:translateY(-4px);
}

/* input */
.form-control{
    border-radius:10px !important;
    padding:10px;
}

/* search button */
.btn-primary{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107) !important;
    border:none !important;
    border-radius:10px !important;
}

/* =========================
   HEADER INFO BOX
========================= */
.course-header{
    background:white;
    padding:15px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    margin-bottom:15px;
    font-weight:600;
}

/* =========================
   TABLE CARD STYLE
========================= */
.table-card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
    transition:0.3s;
}

.table-card:hover{
    transform:translateY(-5px);
}

/* table */
.table{
    border-radius:10px;
    overflow:hidden;
}

/* action buttons */
.btn-info, .btn-secondary{
    border-radius:8px !important;
}

/* =========================
   FLOAT BUTTON
========================= */
.box{
    position:fixed;
    bottom:25px;
    right:25px;
}

.box a{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    padding:12px 16px;
    border-radius:50%;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    display:inline-block;
}

.box a:hover{
    transform:scale(1.1);
}

</style>

<!-- ================= MAIN CONTENT ================= -->
<div class="main-content">

<div class="container-box">

<!-- 🔥 SEARCH CARD -->
<div class="search-card">

<form action="" class="form-inline d-print-none">

    <div class="input-group">
        <input type="text" class="form-control" id="checkid" name="checkid" placeholder="Course ID">

        <div class="input-group-append">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </div>

</form>

</div>

<?php

if (isset($_REQUEST['checkid'])) {

    $cid = $_REQUEST['checkid'];

    $sql = "SELECT * FROM course WHERE course_id='$cid'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        $_SESSION['course_id'] = $row['course_id'];
        $_SESSION['course_name'] = $row['course_name'];

?>

<!-- 🔥 COURSE HEADER -->
<div class="course-header">
    📚 Course ID: <?php echo $row['course_id']; ?>
    &nbsp;&nbsp; | &nbsp;&nbsp;
    Course Name: <?php echo $row['course_name']; ?>
</div>

<?php

$sql2 = "SELECT * FROM lesson WHERE course_id='$cid'";
$result2 = $conn->query($sql2);

?>

<!-- 🔥 TABLE CARD -->
<div class="table-card">

<table class="table table-bordered text-center align-middle">

<thead>
<tr>
<th>Lesson ID</th>
<th>Lesson Name</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while ($row = $result2->fetch_assoc()) { ?>

<tr>
<td><?php echo $row['lesson_id']; ?></td>
<td><?php echo $row['lesson_name']; ?></td>

<td>

<form action="editLesson.php" method="POST" class="d-inline">
    <input type="hidden" name="id" value="<?php echo $row['lesson_id']; ?>">
    <button type="submit" class="btn btn-info">✏️</button>
</form>

<form action="" method="POST" class="d-inline">
    <input type="hidden" name="id" value="<?php echo $row['lesson_id']; ?>">
    <button type="submit" class="btn btn-secondary" name="delete">🗑</button>
</form>

</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

<?php

    } else {
        echo "<div class='alert alert-dark text-center'>Course Not Found!</div>";
    }
}

?>

</div>
</div>

<!-- ================= FLOAT ADD BUTTON ================= -->
<?php
if (isset($_SESSION['course_id'])) {
?>
<div class="box">
    <a href="addLesson.php">➕</a>
</div>
<?php } ?>

<?php
/* ================= DELETE ================= */
if (isset($_POST['delete'])) {

    $sql = "DELETE FROM lesson WHERE lesson_id={$_POST['id']}";

    if ($conn->query($sql)) {
        echo "<script>window.location='Lesson.php';</script>";
    } else {
        echo "<script>alert('Delete Failed');</script>";
    }
}

include_once("Footer.php");
?>