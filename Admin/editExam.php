<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";
$row = [];

/* ================= UPDATE ================= */
if (isset($_POST['reqUpdate'])) {

    if ($_POST['name'] == "" || $_POST['time'] == "") {

        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';

    } else {

        $id   = $_POST['id'];
        $name = $_POST['name'];
        $time = $_POST['time'];

        $sql = "UPDATE exam_category SET 
                exam_name='$name',
                exam_time='$time'
                WHERE id='$id'";

        if ($conn->query($sql)) {
            $msg = '<div class="alert alert-success text-center">✅ Updated Successfully</div>';
            echo "<script>setTimeout(()=>{window.location.href='Exam.php';},300);</script>";
        } else {
            $msg = '<div class="alert alert-danger text-center">❌ Update Failed</div>';
        }
    }
}

/* ================= FETCH ================= */
if (isset($_REQUEST['view'])) {

    $sql = "SELECT * FROM exam_category WHERE id={$_REQUEST['id']}";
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
    max-width:800px;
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

/* SIDEBAR SAFE */
body.sidebar-open .main-content{
    margin-left:0 !important;
}

</style>

<!-- ================= MAIN ================= -->
<div class="main-content">

<div class="container-box">

<div class="card-box">

<div class="card-title">🧠 Edit Exam Category</div>

<?php if(isset($msg)) echo $msg; ?>

<form method="POST">

<!-- ID -->
<div class="mb-3">
<label>Exam ID</label>
<input type="text" name="id" class="form-control"
value="<?php echo $row['id'] ?? ''; ?>" readonly>
</div>

<!-- NAME -->
<div class="mb-3">
<label>Exam Name</label>
<input type="text" name="name" class="form-control"
value="<?php echo $row['exam_name'] ?? ''; ?>">
</div>

<!-- TIME -->
<div class="mb-3">
<label>Exam Duration</label>
<input type="text" name="time" class="form-control"
value="<?php echo $row['exam_time'] ?? ''; ?>">
</div>

<!-- BUTTON -->
<div class="text-center mt-3">

<button class="btn-theme" name="reqUpdate">
🔄 Update
</button>

<a href="Exam.php" class="btn btn-secondary ms-2">
Close
</a>

</div>

</form>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>