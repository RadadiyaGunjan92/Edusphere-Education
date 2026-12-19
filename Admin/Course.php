<?php
include_once("Header.php");
include_once("../DB_Files/db.php");
?>
<?php include("back-button.php"); ?>


<style>

/* ALWAYS CENTER CONTENT */
.main-content{
    width:100%;
    min-height:100vh;
    padding:100px 20px 20px;
    box-sizing:border-box;

    display:flex;
    justify-content:center;
    align-items:flex-start;

    margin-left:0 !important;
}

/* CARD - TRUE CENTER BLOCK */
.card-box{
    width:100%;
    max-width:850px;

    margin:0 auto;   /* 🔥 MAIN FIX */
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
}

/* TABLE */
.table{
    width:100%;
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

.table th{
    background:#f8f9fa;
}

/* BUTTON */
.btn-theme{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:8px 18px;
    border-radius:10px;
    font-weight:600;
}

.add-btn{
    position:fixed;
    bottom:25px;
    right:25px;
}

.add-btn button{
    border:none;
    padding:12px 18px;
    border-radius:50px;
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    font-weight:bold;
}

</style>

<div class="main-content">

<div class="card-box">

<div class="card-title">📚 Course List</div>

<?php
$sql = "SELECT * FROM course";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
?>

<table class="table table-bordered text-center">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Author</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
<td><?php echo $row['course_id']; ?></td>
<td><?php echo $row['course_name']; ?></td>
<td><?php echo $row['course_author']; ?></td>

<td>
<form action="editCourse.php" method="POST">
<input type="hidden" name="id" value="<?php echo $row['course_id']; ?>">
<button class="btn-theme">Edit</button>
</form>
</td>

</tr>

<?php } ?>

</tbody>
</table>

<?php } ?>

</div>

</div>

<a href="addCourse.php" class="add-btn">
<button>➕ Add Course</button>
</a>

<?php include_once("Footer.php"); ?>