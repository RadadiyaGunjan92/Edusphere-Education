<?php
include_once("ProfileHeader.php");
include_once("../DB_Files/db.php");

$stu_email = $_SESSION['stu_email'];
?>

<style>

/* MAIN CONTENT FIX */
.main-content{
    margin-left:230px;
    padding:25px;
}

/* CARD */
.result-container{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* HEADER */
.result-title{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    padding:10px;
    border-radius:10px;
    text-align:center;
    margin-bottom:20px;
}

/* TABLE */
.table{
    background:white;
    border-radius:10px;
    overflow:hidden;
}

.table th{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00);
    color:white;
}

/* MOBILE */
@media(max-width:768px){
    .main-content{
        margin-left:0;
        padding:15px;
    }
}

</style>

<div class="main-content">

<div class="result-container">

<div class="result-title">
    <h4>📊 Old Results</h4>
</div>

<?php

$sql = "SELECT * FROM exam_result WHERE email='$stu_email' ORDER BY exam_time DESC";
$result = $conn->query($sql);

if($result->num_rows > 0){
?>

<table class="table text-center fw-bold">

<thead>
<tr>
    <th>Category</th>
    <th>Marks</th>
    <th>Date</th>
</tr>
</thead>

<tbody>

<?php
while ($row = $result->fetch_assoc()) {

    echo '<tr>';
    echo '<td>'.$row['exam_type'].'</td>';
    echo '<td>'.$row['mark'].'%</td>';
    echo '<td>'.$row['exam_time'].'</td>';
    echo '</tr>';
}
?>

</tbody>
</table>

<?php
}else{
    echo "<p class='text-center text-danger fw-bold'>No Result Found ❌</p>";
}
?>

</div>
</div>