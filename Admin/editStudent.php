<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";
$row = [];
$stu_email = "";

/* ================= UPDATE ================= */
if (isset($_POST['reqUpdate'])) {

    if ($_POST['stu_id'] == "" || $_POST['stu_name'] == "" || $_POST['stu_email'] == "" || $_POST['stu_pass'] == "") {

        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';

    } else {

        $sid = $_POST['stu_id'];
        $sname = $_POST['stu_name'];
        $semail = $_POST['stu_email'];
        $spass = $_POST['stu_pass'];
        $socc = $_POST['stu_occ'];

        $sql = "UPDATE students SET 
                stu_name='$sname',
                stu_email='$semail',
                stu_pass='$spass',
                stu_occ='$socc'
                WHERE stu_id='$sid'";

        if ($conn->query($sql)) {
            $msg = '<div class="alert alert-success text-center">✅ Updated Successfully</div>';
            echo "<script>setTimeout(()=>{window.location.href='Students.php';},400);</script>";
        } else {
            $msg = '<div class="alert alert-danger text-center">❌ Update Failed</div>';
        }
    }
}

/* ================= FETCH ================= */
if (isset($_REQUEST['view'])) {

    $sql = "SELECT * FROM students WHERE stu_id={$_REQUEST['id']}";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stu_email = $row['stu_email'];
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

/* ================= CENTER LAYOUT ================= */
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

/* BUTTON */
.btn-theme{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:10px 18px;
    border-radius:10px;
    font-weight:600;
}

/* TABLE */
.table{
    margin-top:15px;
}

/* FIX SIDEBAR SHIFT */
body.sidebar-open .main-content{
    margin-left:0 !important;
}

</style>

<!-- ================= MAIN ================= -->
<div class="main-content">

<div class="container-box">

<div class="card-box">

<div class="card-title">👨‍🎓 Edit Student</div>

<?php echo $msg; ?>

<form method="POST">

<input type="hidden" name="stu_id" value="<?php echo $row['stu_id'] ?? ''; ?>">

<!-- ID -->
<div class="mb-3">
<label>ID</label>
<input type="text" class="form-control"
value="<?php echo $row['stu_id'] ?? ''; ?>" readonly>
</div>

<!-- NAME -->
<div class="mb-3">
<label>Name</label>
<input type="text" name="stu_name" class="form-control"
value="<?php echo $row['stu_name'] ?? ''; ?>">
</div>

<!-- EMAIL -->
<div class="mb-3">
<label>Email</label>
<input type="text" name="stu_email" class="form-control"
value="<?php echo $row['stu_email'] ?? ''; ?>" readonly>
</div>

<!-- PASSWORD -->
<div class="mb-3">
<label>Password</label>
<input type="text" name="stu_pass" class="form-control"
value="<?php echo $row['stu_pass'] ?? ''; ?>" readonly>
</div>

<!-- OCCUPATION -->
<div class="mb-3">
<label>Occupation</label>
<input type="text" name="stu_occ" class="form-control"
value="<?php echo $row['stu_occ'] ?? ''; ?>">
</div>

<!-- BUTTONS -->
<div class="text-center mt-3">

<button class="btn-theme" name="reqUpdate">
🔄 Update
</button>

<button type="submit" name="delete" class="btn btn-warning ms-2">
🗑 Delete
</button>

<a href="Students.php" class="btn btn-secondary ms-2">
Close
</a>

</div>

</form>

</div>

<!-- ================= ENROLLMENT ================= -->
<div class="card-box mt-4">

<div class="card-title">📚 Enrolled Courses</div>

<?php
if ($stu_email != "") {

$sql = "SELECT * FROM courseorder WHERE stu_email='$stu_email'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
?>

<table class="table table-bordered text-center">

<thead>
<tr>
<th>Course ID</th>
<th>Course Name</th>
</tr>
</thead>

<tbody>

<?php while($r = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $r['course_id']; ?></td>
<td><?php echo $r['course_name']; ?></td>
</tr>
<?php } ?>

</tbody>
</table>

<?php
} else {
    echo "<div class='alert alert-info text-center'>❌ No Enrolled Courses</div>";
}

}
?>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>