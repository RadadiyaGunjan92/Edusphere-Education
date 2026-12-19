<?php

include_once("../DB_Files/db.php");
include_once("Header.php");

$email = $_SESSION['email'];
$passmsg = "";

/* ================= UPDATE PASSWORD ================= */
if (isset($_POST['updatePass'])) {

    if (empty($_POST['admin_pass'])) {
        $passmsg = '<div class="alert alert-warning text-center">⚠️ Password Required</div>';
    } else {

        $pass = $_POST['admin_pass'];

        $sql = "SELECT * FROM admin WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {

            $sql = "UPDATE admin SET password='$pass' WHERE email='$email'";

            if ($conn->query($sql)) {
                $passmsg = '<div class="alert alert-success text-center">✅ Password Updated Successfully</div>';
            } else {
                $passmsg = '<div class="alert alert-danger text-center">❌ Update Failed</div>';
            }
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
   CENTER FIX
========================= */
.main-content{
    width:100%;
    min-height:100vh;
    padding:100px 20px 30px;

    display:flex;
    justify-content:center;
    align-items:flex-start;

    margin-left:0 !important;
    box-sizing:border-box;
}

/* container */
.container-box{
    width:100%;
    max-width:700px;
}

/* =========================
   CARD STYLE
========================= */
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
    padding:10px;
    border-radius:10px;
    font-weight:bold;
    text-align:center;
    margin-bottom:20px;
}

/* INPUTS */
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

/* sidebar open no shift */
body.sidebar-open .main-content{
    margin-left:0 !important;
}

</style>

<!-- ================= MAIN ================= -->
<div class="main-content">

<div class="container-box">

<div class="card-box">

<div class="card-title">🔐 Change Password</div>

<?php echo $passmsg; ?>

<form method="POST">

<!-- EMAIL -->
<div class="mb-3">
<label class="form-label">Email</label>
<input type="text" class="form-control"
value="<?php echo $_SESSION['email']; ?>" readonly>
</div>

<!-- PASSWORD -->
<div class="mb-4">
<label class="form-label">New Password</label>
<input type="password" name="admin_pass" class="form-control"
placeholder="Enter new password">
</div>

<!-- BUTTON -->
<div class="text-center">
<button class="btn-theme" name="updatePass">
🔄 Update Password
</button>
</div>

</form>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>