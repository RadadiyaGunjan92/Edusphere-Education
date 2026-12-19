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
   MAIN CENTER LAYOUT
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
    max-width:1100px;
}

/* =========================
   CARD STYLE
========================= */
.card-box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
    transition:0.3s;
}

.card-box:hover{
    transform:translateY(-5px);
}

/* title */
.card-title{
    background:linear-gradient(45deg,#ff3b3b,#ff9800,#ffc107);
    color:white;
    padding:10px;
    border-radius:10px;
    font-weight:bold;
    text-align:center;
    margin-bottom:15px;
}

/* table */
.table{
    background:white;
    border-radius:10px;
    overflow:hidden;
}

/* button */
.btn-theme{
    display:inline-block;
    padding:8px 16px;
    border-radius:8px;
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    text-decoration:none;
    font-weight:600;
    border:none;
    transition:0.3s;
}

.btn-theme:hover{
    transform:scale(1.05);
}

</style>

<!-- ================= MAIN CONTENT ================= -->
<div class="main-content">

<div class="container-box">

<!-- 🔥 CARD -->
<div class="card-box">

<div class="card-title">📚 Exam Categories</div>

<?php
$sql = "SELECT * FROM exam_category";
$result = $conn->query($sql);

if($result->num_rows > 0){
?>

<table class="table table-bordered text-center align-middle">

<thead>
<tr>
<th>ID</th>
<th>Category Name</th>
<th>Time</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['exam_name']; ?></td>
<td><?php echo $row['exam_time']; ?> min</td>

<td>

<form action="addQuestion.php" method="POST" class="d-inline">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <button class="btn-theme">➕ Add Question</button>
</form>

</td>
</tr>

<?php } ?>

</tbody>

</table>

<?php } else { ?>

<div class="alert alert-info text-center">
    ❌ No Exam Categories Found
</div>

<?php } ?>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>