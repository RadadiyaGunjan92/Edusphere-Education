<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

if (isset($_POST['submit'])) {

    if ($_POST['category'] == "" || $_POST['time'] == "") {
        $msg = "<div class='alert alert-warning text-center'>All Fields Required</div>";
    } else {

        $category = $_POST['category'];
        $time = $_POST['time'];

        $sql = "INSERT INTO exam_category(exam_name, exam_time)
                VALUES ('$category','$time')";

        if ($conn->query($sql)) {
            $msg = "<div class='alert alert-success text-center'>Category Added Successfully</div>";
        } else {
            $msg = "<div class='alert alert-danger text-center'>Insert Failed</div>";
        }
    }
}
?>
<?php include("back-button.php"); ?>


<style>

/* =========================
   GLOBAL
========================= */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#fff5f5,#fffaf0);
}

/* =========================
   MAIN CENTER LAYOUT
========================= */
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
    max-width:1100px;
}

/* =========================
   CARD STYLE
========================= */
.card-box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
    transition:0.3s;
}

.card-box:hover{
    transform:translateY(-5px);
}

/* title */
.card-title{
    background:linear-gradient(45deg,#ff3b3b,#ff9800,#ffc107);
    color:white;
    padding:10px;
    border-radius:10px;
    font-weight:bold;
    text-align:center;
    margin-bottom:15px;
}

/* input */
.form-control{
    border-radius:10px !important;
    padding:10px;
}

/* button */
.btn-success{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107) !important;
    border:none !important;
    border-radius:10px !important;
}

/* table */
.table{
    background:white;
    border-radius:10px;
    overflow:hidden;
}

/* delete/edit buttons */
.btn-info, .btn-secondary{
    border-radius:8px !important;
}

</style>

<!-- ================= MAIN CONTENT ================= -->
<div class="main-content">

<div class="container-box">

<div class="row">

<!-- ================= LEFT FORM ================= -->
<div class="col-lg-6 mb-4">

<div class="card-box">

<div class="card-title">➕ Add Exam Category</div>

<?php if(isset($msg)) echo $msg; ?>

<form method="POST">

    <label><b>Select Course</b></label>
    <select class="form-control mb-3" name="category">

        <option disabled selected>-- Select Category --</option>

        <?php
        $sql = "SELECT * FROM course";
        $result = $conn->query($sql);

        while($row = $result->fetch_assoc()){
            echo "<option value='{$row['course_name']}'>{$row['course_name']}</option>";
        }
        ?>

    </select>

    <label><b>Time (Minutes)</b></label>
    <input type="text" name="time" class="form-control mb-3" placeholder="Enter Time">

    <button type="submit" name="submit" class="btn btn-success w-100">
        Add Exam
    </button>

</form>

</div>

</div>

<!-- ================= RIGHT TABLE ================= -->
<div class="col-lg-6 mb-4">

<div class="card-box">

<div class="card-title">📋 Categories</div>

<?php
$sql = "SELECT * FROM exam_category";
$result = $conn->query($sql);

if($result->num_rows > 0){
?>

<table class="table table-bordered text-center mt-2">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Time</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['exam_name']; ?></td>
<td><?php echo $row['exam_time']; ?></td>

<td>

<form action="editExam.php" method="POST" class="d-inline">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <button class="btn btn-info">✏️</button>
</form>
<br><br>

<form action="" method="POST" class="d-inline">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <button class="btn btn-secondary" name="delete">🗑</button>
</form>

</td>
</tr>

<?php } ?>

</tbody>

</table>

<?php } else { ?>
    <div class="alert alert-info text-center">No Exam Found</div>
<?php } ?>

</div>

</div>

</div>

</div>

</div>

<?php
/* ================= DELETE ================= */
if(isset($_POST['delete'])){

    $id = $_POST['id'];

    $sql = "DELETE FROM exam_category WHERE id='$id'";

    if($conn->query($sql)){
        echo "<script>window.location='Exam.php';</script>";
    } else {
        echo "<script>alert('Delete Failed');</script>";
    }
}

include_once("Footer.php");
?>