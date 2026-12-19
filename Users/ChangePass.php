<?php
include_once("../DB_Files/db.php");
include_once("ProfileHeader.php");

$stu_email = $_SESSION['stu_email'];

if(isset($_REQUEST['updatePass'])){
    if($_REQUEST['stu_pass'] == ""){
        $passmsg = '<div class="alert alert-warning mt-3">All Fields Required</div>';
    } else {
        $stu_pass = md5($_REQUEST['stu_pass']);

        $sql = "UPDATE students SET stu_pass='$stu_pass' WHERE stu_email='$stu_email'";
        if($conn->query($sql) == TRUE){
            $passmsg = '<div class="alert alert-success mt-3">Password Updated Successfully</div>';
        } else {
            $passmsg = '<div class="alert alert-danger mt-3">Update Failed</div>';
        }
    }
}
?>

<style>

/* ❌ IMPORTANT: Navbar / body override nai karvu */

/* ================= PAGE WRAPPER ================= */
.page-wrapper{
    min-height:100vh;
    padding-top:110px;
}

/* ================= CENTER ================= */
.main-content{
    display:flex;
    justify-content:center;
    padding:20px;
}

/* ================= CARD ================= */
.card-ui{
    width:95%;
    max-width:600px;
    background:white;
    padding:30px;
    border-radius:16px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    transition:0.3s;
}

/* HOVER EFFECT */
.card-ui:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}

/* ================= TITLE ================= */
.title-bar{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    padding:10px;
    border-radius:10px;
    text-align:center;
    font-weight:bold;
    margin-bottom:20px;
}

/* ================= INPUT ================= */
.form-control{
    border-radius:10px;
    padding:10px;
    border:1px solid #ddd;
    transition:0.3s;
}

.form-control:focus{
    border-color:#ff7a00;
    box-shadow:0 0 8px rgba(255,122,0,0.2);
}

/* ================= BUTTON ================= */
.gradient-btn{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:10px;
    border-radius:10px;
    font-weight:600;
    transition:0.3s;
    width:100%;
}

.gradient-btn:hover{
    transform:scale(1.05);
}

/* MOBILE */
@media(max-width:768px){
    .card-ui{
        width:95%;
    }
}

</style>

<div class="page-wrapper">

<div class="main-content">

<div class="card-ui">

<div class="title-bar">🔐 Change Password</div>

<form method="POST">

<?php if(isset($passmsg)) echo $passmsg; ?>

<label>Email</label>
<input type="text" class="form-control" value="<?php echo $stu_email; ?>" readonly>

<br>

<label>New Password</label>
<input type="password" name="stu_pass" class="form-control" placeholder="Enter new password">

<br>

<button type="submit" name="updatePass" class="gradient-btn">
    Update Password
</button>

</form>

</div>

</div>

</div>