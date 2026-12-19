<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";

if (isset($_REQUEST['certificateSubmitBtn'])) {

    if ($_FILES['certificate']['name'] == "") {
        $msg = '<div class="alert alert-warning text-center">⚠️ Please Select Certificate File</div>';
    } else {

        $imgname = $_FILES['certificate']['name'];
        $tmp = $_FILES['certificate']['tmp_name'];

        $extension = pathinfo($imgname, PATHINFO_EXTENSION);

        $newname = "Certificate_" . time() . "." . $extension;

        $path = '../Images/Certificate/' . $newname;

        if (move_uploaded_file($tmp, $path)) {

            $sql = "INSERT INTO certificate(certificate) VALUES ('$newname')";

            if ($conn->query($sql)) {
                echo "<script>alert('✅ Certificate Added Successfully');window.location='AddCertificate.php';</script>";
            } else {
                $msg = '<div class="alert alert-danger text-center">❌ Database Error</div>';
            }

        } else {
            $msg = '<div class="alert alert-warning text-center">❌ Upload Failed</div>';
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
   CENTER LAYOUT (NO SHIFT)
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
    max-width:900px;
}

/* =========================
   CARD STYLE (SEARCH STYLE)
========================= */
.card-box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
    transition:0.3s;
    margin-bottom:20px;
}

/* hover */
.card-box:hover{
    transform:translateY(-5px);
}

/* TITLE */
.card-title{
    font-weight:bold;
    text-align:center;
    margin-bottom:15px;
    padding:10px;
    border-radius:10px;
    color:white;
    background:linear-gradient(45deg,#ff3b3b,#ff9800,#ffc107);
}

/* INPUT */
.form-control{
    border-radius:10px !important;
    padding:10px;
}

/* focus */
.form-control:focus{
    border-color:#ff9800;
    box-shadow:0 0 8px rgba(255,152,0,0.4);
}

/* BUTTON */
.btn-theme{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:8px 18px;
    border-radius:8px;
    font-weight:600;
    text-decoration:none;
}

/* RESULT BOX STYLE (same card feel) */
.result-box{
    background:white;
    padding:20px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
}

</style>

<!-- ================= MAIN ================= -->
<div class="main-content">

<div class="container-box">

<!-- 🔥 UPLOAD CARD -->
<div class="card-box">

<div class="card-title">🎓 Add Certificate</div>

<?php echo $msg; ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Upload Certificate</label>
<input type="file" name="certificate" class="form-control">
</div>

<div class="text-center mt-3">

<button class="btn-theme" type="submit" name="certificateSubmitBtn">
🚀 Upload
</button>

<a href="Dashboard.php" class="btn btn-secondary ms-2">
Cancel
</a>

</div>

</form>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>