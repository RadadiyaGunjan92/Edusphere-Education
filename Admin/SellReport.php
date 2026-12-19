<?php
include_once("Header.php");
include_once("../DB_Files/db.php");
?>
<?php include("back-button.php"); ?>


<style>

/* =========================
   GLOBAL LAYOUT FIX
========================= */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#fff5f5,#fffaf0);
}

/* =========================
   MAIN CENTER WRAPPER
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
    max-width:1100px;
}

/* =========================
   CARD STYLE (UNIFORM)
========================= */
.card-box{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 18px 50px rgba(0,0,0,0.15);
    transition:0.3s;
    width:100%;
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

/* INPUT STYLE */
input[type="date"]{
    padding:8px;
    border-radius:8px;
    border:1px solid #ddd;
}

/* BUTTON */
.btn-theme{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:8px 18px;
    border-radius:10px;
    font-weight:600;
    transition:0.3s;
}

.btn-theme:hover{
    transform:scale(1.05);
}

/* TABLE */
.table{
    margin-top:20px;
}

body.sidebar-open .main-content{
    margin-left:0 !important;
}

</style>

<!-- ================= MAIN ================= -->
<div class="main-content">

<div class="container-box">

<div class="card-box">

<div class="card-title">📊 Report</div>

<!-- SEARCH FORM -->
<form method="POST" class="text-center">

    <input type="date" name="start">
    <span class="mx-2">to</span>
    <input type="date" name="end">

    <button type="submit" class="btn-theme mt-2" name="searchsubmit">
        View
    </button>

</form>

<?php
if (isset($_REQUEST['searchsubmit'])) {

    $start = $_REQUEST['start'];
    $end   = $_REQUEST['end'];

    $sql = "SELECT * FROM courseorder WHERE date BETWEEN '$start' AND '$end'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
?>

<table class="table table-bordered text-center mt-4">

<thead>
<tr>
<th>Order ID</th>
<th>Course ID</th>
<th>Email</th>
<th>Date</th>
<th>Amount</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
<td><?php echo $row["order_id"]; ?></td>
<td><?php echo $row["course_id"]; ?></td>
<td><?php echo $row["stu_email"]; ?></td>
<td><?php echo $row["date"]; ?></td>
<td><?php echo $row["amount"]; ?></td>
</tr>

<?php } ?>

</tbody>
</table>

<?php
    } else {
        echo "<div class='alert alert-warning text-center mt-3'>❌ No Record Found</div>";
    }
}
?>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>