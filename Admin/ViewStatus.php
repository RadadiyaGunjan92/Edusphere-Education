<?php

include_once("Header.php");
include_once("../DB_Files/db.php");

$row = null;

/* ================= FETCH DATA ================= */
if (isset($_REQUEST['view'])) {

    $id = $_REQUEST['id'];

    $sql = "SELECT * FROM courseorder WHERE co_id=$id";
    $result = $conn->query($sql);

    $row = $result->fetch_assoc();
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
    box-sizing:border-box;
}

.container-box{
    width:100%;
    max-width:800px;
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
    text-decoration:none;
    display:inline-block;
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

<div class="card-title">💳 Payment Details</div>

<!-- ORDER ID -->
<div class="mb-3">
<label>Order ID</label>
<input type="text" class="form-control"
value="<?php echo $row['order_id'] ?? ''; ?>" readonly>
</div>

<!-- EMAIL -->
<div class="mb-3">
<label>Student Email</label>
<input type="text" class="form-control"
value="<?php echo $row['stu_email'] ?? ''; ?>" readonly>
</div>

<!-- COURSE ID -->
<div class="mb-3">
<label>Course ID</label>
<input type="text" class="form-control"
value="<?php echo $row['course_id'] ?? ''; ?>" readonly>
</div>

<!-- AMOUNT -->
<div class="mb-3">
<label>Amount</label>
<input type="text" class="form-control"
value="<?php echo $row['amount'] ?? ''; ?>" readonly>
</div>

<!-- DATE -->
<div class="mb-3">
<label>Date</label>
<input type="text" class="form-control"
value="<?php echo $row['date'] ?? ''; ?>" readonly>
</div>

<!-- BUTTON -->
<div class="text-center mt-3">
<a href="PaymentStatus.php" class="btn-theme">🔙 Close</a>
</div>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>