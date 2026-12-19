<?php
include_once("Header.php");
include_once("../DB_Files/db.php");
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
   CENTER LAYOUT FIX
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

/* TABLE */
.table{
    margin-top:10px;
}

/* BUTTON */
.btn-theme{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:6px 14px;
    border-radius:8px;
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

<div class="card-title">💳 Payment Status</div>

<?php
$sql = "SELECT * FROM courseorder";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
?>

<table class="table table-bordered text-center">

<thead>
<tr>
<th>Order ID</th>
<th>Student Email</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
<td><?php echo $row['order_id']; ?></td>
<td><?php echo $row['stu_email']; ?></td>

<td>

<form action="ViewStatus.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $row['co_id']; ?>">
    <button type="submit" class="btn-theme">
        👁 View
    </button>
</form>

</td>

</tr>

<?php } ?>

</tbody>
</table>

<?php
} else {
    echo "<div class='alert alert-info text-center'>❌ Payment Not Found</div>";
}
?>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>