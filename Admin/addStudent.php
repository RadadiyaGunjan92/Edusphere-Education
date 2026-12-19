<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";
$error_msg = [];

/* ================= INSERT STUDENT ================= */
if (isset($_REQUEST['newStuSubmitBtn'])) {

    if (
        empty($_REQUEST['stu_name']) ||
        empty($_REQUEST['stu_email']) ||
        empty($_REQUEST['stu_pass']) ||
        empty($_REQUEST['stu_occ'])
    ) {
        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';
    } else {

        $stu_name = $_REQUEST['stu_name'];
        $stu_email = $_REQUEST['stu_email'];
        $stu_pass = $_REQUEST['stu_pass'];
        $stu_occ = $_REQUEST['stu_occ'];

        $email_query = "SELECT * FROM students WHERE stu_email='$stu_email'";
        $email_query_run = mysqli_query($conn, $email_query);

        if (mysqli_num_rows($email_query_run) > 0) {
            $error_msg['Email'] = "❌ Email Already Taken";
        } else {

            $stu_pass = md5($stu_pass);

            $sql = "INSERT INTO students(stu_name, stu_email, stu_pass, stu_occ)
                    VALUES ('$stu_name','$stu_email','$stu_pass','$stu_occ')";

            if ($conn->query($sql)) {
                echo "<script>alert('✅ Student Added Successfully');window.location='Students.php';</script>";
            } else {
                $msg = '<div class="alert alert-danger text-center">❌ Student Add Failed</div>';
            }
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
    max-width:850px;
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

/* ERROR TEXT */
.text-danger{
    font-size:13px;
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

<div class="card-title">🎓 Add New Student</div>

<?php echo $msg; ?>

<form method="POST">

<!-- NAME -->
<div class="mb-3">
<label>Name</label>
<input type="text" name="stu_name" class="form-control">
</div>

<!-- EMAIL -->
<div class="mb-3">
<label>Email</label>
<input type="email" name="stu_email" class="form-control">

<?php
if (isset($error_msg['Email'])) {
    echo "<div class='text-danger mt-1'>".$error_msg['Email']."</div>";
}
?>
</div>

<!-- PASSWORD -->
<div class="mb-3">
<label>Password</label>
<input type="password" name="stu_pass" class="form-control">
</div>

<!-- OCCUPATION -->
<div class="mb-4">
<label>Occupation</label>
<input type="text" name="stu_occ" class="form-control">
</div>

<!-- BUTTON -->
<div class="text-center">
<button class="btn-theme" name="newStuSubmitBtn">🚀 Submit</button>
<a href="Students.php" class="btn btn-secondary">Cancel</a>
</div>

</form>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>