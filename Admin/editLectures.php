<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";
$row = [];

/* ================= UPDATE ================= */
if (isset($_POST['reqUpdate'])) {

    if ($_POST['lec_name'] == "" || $_POST['lec_design'] == "") {

        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';

    } else {

        $lid    = $_POST['lec_id'];
        $lname  = $_POST['lec_name'];
        $ldesign = $_POST['lec_design'];

        $sql = "UPDATE lectures SET 
                l_name='$lname',
                l_design='$ldesign'
                WHERE l_id='$lid'";

        if ($conn->query($sql)) {
            $msg = '<div class="alert alert-success text-center">✅ Updated Successfully</div>';
        } else {
            $msg = '<div class="alert alert-danger text-center">❌ Update Failed</div>';
        }
    }
}

/* ================= FETCH ================= */
if (isset($_REQUEST['view'])) {

    $sql = "SELECT * FROM lectures WHERE l_id={$_REQUEST['id']}";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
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

/* ================= CENTER ================= */
.main-content{
    width:100%;
    min-height:100vh;
    padding:100px 20px 30px;

    display:flex;
    justify-content:center;
    align-items:flex-start;

    margin-left:0 !important;
}

.container-box{
    width:100%;
    max-width:900px;
}

/* ================= CARD ================= */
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

/* IMAGE */
img{
    border-radius:10px;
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

/* SIDEBAR SAFE */
body.sidebar-open .main-content{
    margin-left:0 !important;
}

</style>

<!-- ================= MAIN ================= -->
<div class="main-content">

<div class="container-box">

<div class="card-box">

<div class="card-title">🎥 Edit Lecture</div>

<?php if(isset($msg)) echo $msg; ?>

<form method="POST">

<!-- ID -->
<div class="mb-3">
<label>Lecture ID</label>
<input type="text" name="lec_id" class="form-control"
value="<?php echo $row['l_id'] ?? ''; ?>" readonly>
</div>

<!-- NAME -->
<div class="mb-3">
<label>Lecture Name</label>
<input type="text" name="lec_name" class="form-control"
value="<?php echo $row['l_name'] ?? ''; ?>">
</div>

<!-- DESIGNATION -->
<div class="mb-3">
<label>Lecture Designation</label>
<input type="text" name="lec_design" class="form-control"
value="<?php echo $row['l_design'] ?? ''; ?>">
</div>

<!-- IMAGE -->
<div class="mb-3 text-center">
<label>Lecture Image</label><br>

<img src="<?php echo $row['l_img'] ?? ''; ?>" 
style="height:250px;width:350px;" class="img-thumbnail">
</div>

<!-- BUTTON -->
<div class="text-center mt-3">

<button class="btn-theme" name="reqUpdate">
🔄 Update
</button>

<a href="Lectures.php" class="btn btn-secondary ms-2">
Close
</a>

</div>

</form>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>