<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";

if (isset($_REQUEST['lecSubmitBtn'])) {

    if (
        empty($_REQUEST['lec_name']) ||
        empty($_REQUEST['lec_design'])
    ) {
        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';
    } else {

        $lec_name = mysqli_real_escape_string($conn, $_REQUEST['lec_name']);
        $lec_design = mysqli_real_escape_string($conn, $_REQUEST['lec_design']);

        $imgname = $_FILES['lec_link']['name'];
        $tmp = $_FILES['lec_link']['tmp_name'];

        $newname = "lecture_" . time() . "_" . $imgname;
        $path = '../Images/Lectures/' . $newname;

        move_uploaded_file($tmp, $path);

        $sql = "INSERT INTO lectures (l_name, l_design, l_img) 
                VALUES ('$lec_name','$lec_design','$path')";

        if ($conn->query($sql)) {
            echo "<script>alert('✅ Lecture Added Successfully');window.location='Lectures.php';</script>";
        } else {
            $msg = '<div class="alert alert-danger text-center">❌ Lecture Add Failed</div>';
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
    max-width:800px;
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

<div class="card-title">👨‍🏫 Add Lecture</div>

<?php echo $msg; ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Lecture Name</label>
<input type="text" name="lec_name" class="form-control">
</div>

<div class="mb-3">
<label>Lecture Designation</label>
<input type="text" name="lec_design" class="form-control">
</div>

<div class="mb-4">
<label>Lecture Image</label>
<input type="file" name="lec_link" class="form-control">
</div>

<div class="text-center">
<button class="btn-theme" name="lecSubmitBtn">🚀 Submit</button>
<a href="Lectures.php" class="btn btn-secondary">Cancel</a>
</div>

</form>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>