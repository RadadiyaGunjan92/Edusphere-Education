<?php
include_once("ProfileHeader.php");
include_once("../DB_Files/db.php");
?>

<style>

/* ❌ REMOVE navbar/body override */

/* ================= PAGE WRAPPER ================= */
.page-wrapper{
    min-height:100vh;
    padding-top:110px;
}

/* ================= CENTER ================= */
.main-content{
    width:100%;
    display:flex;
    justify-content:center;
    padding:20px;
}

/* ================= CARD ================= */
.card-ui{
    width:95%;
    max-width:1200px;
    background:white;
    padding:30px;
    border-radius:16px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    transition:0.3s;
}

.card-ui:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}

/* ================= TITLE ================= */
.title-bar{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    padding:12px;
    border-radius:10px;
    text-align:center;
    font-weight:bold;
    margin-bottom:20px;
}

/* ================= TABLE ================= */
.table{
    border-collapse: collapse; /* IMPORTANT */
    width:100%;
}

/* horizontal + vertical lines */
.table th,
.table td{
    border:1px solid #e0e0e0;  /* 🔥 aa vertical + horizontal line aapse */
    padding:12px;
}

/* header style */
.table th{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    font-weight:600;
}

/* row hover */
.table tbody tr:hover{
    background:#fff5f0;
}

/* ================= BUTTON ================= */
.btn-success{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    border-radius:8px;
    padding:8px 15px;
    transition:0.3s;
}

.btn-success:hover{
    transform:scale(1.05);
}

/* ================= MOBILE ================= */
@media(max-width:768px){
    .card-ui{
        width:95%;
    }

    .table{
        font-size:13px;
    }
}

</style>

<!-- ================= PAGE ================= -->
<div class="page-wrapper">

<div class="main-content">

<div class="card-ui">

<div class="title-bar">🎓 Quiz Result</div>

<?php
$sql = "SELECT * FROM exam_result WHERE email='$_SESSION[stu_email]'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
?>

<table class="table table-hover text-center align-middle">
<thead>
<tr>
<th>Category</th>
<th>Total Q</th>
<th>Correct</th>
<th>Wrong</th>
<th>Marks</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php 
while ($row = $result->fetch_assoc()) {

    echo '<tr>';

    echo '<td>' . $row['exam_type'] . '</td>';
    echo '<td>' . $row['total_question'] . '</td>';
    echo '<td style="color:green;font-weight:bold;">' . $row['correct_answer'] . '</td>';
    echo '<td style="color:red;font-weight:bold;">' . $row['wrong_answer'] . '</td>';
    echo '<td>' . round($row['mark'],2) . '%</td>';
    echo '<td>' . $row['exam_time'] . '</td>';

    echo '<td>
    <form action="GenarateCertificate.php" method="POST">
        <input type="hidden" name="exam_name" value="'.$row["exam_type"].'">
        <input type="hidden" name="marks" value="'.$row["mark"].'">
        <button type="submit" class="btn btn-success">
            🎓 Get Certificate
        </button>
    </form>
    </td>';

    echo '</tr>';
}
?>

</tbody>
</table>
<?php 
}else{ 
echo "<p class='text-center'>No Result Found.</p>";
} 
?>

</div>

</div>

</div>