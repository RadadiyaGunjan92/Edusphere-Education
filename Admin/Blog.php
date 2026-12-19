<?php
include_once("Header.php");
include_once("../DB_Files/db.php");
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
    max-width:1000px;
}

/* ================= CARD ================= */
.card-box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
    transition:0.3s;
}

/* hover */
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

/* buttons */
.btn-theme{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:6px 14px;
    border-radius:8px;
    font-weight:600;
}

/* DELETE */
.btn-danger{
    border-radius:8px;
    padding:6px 14px;
}

/* FLOAT BUTTON */
.add-btn{
    position:fixed;
    bottom:25px;
    right:25px;
}

.add-btn a{
    display:flex;
    align-items:center;
    justify-content:center;
    width:55px;
    height:55px;
    border-radius:50%;
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    font-size:26px;
    text-decoration:none;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

</style>

<!-- ================= MAIN ================= -->
<div class="main-content">

<div class="container-box">

<div class="card-box">

<div class="card-title">📝 Blog List</div>

<?php
$sql = "SELECT * FROM blog";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
?>

<table class="table table-bordered text-center align-middle">

<thead>
<tr>
<th>Blog ID</th>
<th>Blog Title</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
<td><?php echo $row['b_id']; ?></td>
<td><?php echo $row['b_title']; ?></td>

<td class="d-flex justify-content-center gap-2">

<!-- EDIT -->
<form action="editBlog.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $row['b_id']; ?>">
    <button class="btn-theme">✏️ Edit</button>
</form>

<!-- DELETE -->
<form action="" method="POST" onsubmit="return confirm('Are you sure?');">
    <input type="hidden" name="id" value="<?php echo $row['b_id']; ?>">
    <button class="btn btn-danger" name="delete">🗑 Delete</button>
</form>

</td>

</tr>

<?php } ?>

</tbody>
</table>

<?php } else { ?>
    <div class="alert alert-info text-center">❌ Blog Not Found</div>
<?php } ?>

</div>

</div>

</div>

<!-- ================= FLOAT ADD BUTTON ================= -->
<div class="add-btn">
    <a href="addBlog.php">+</a>
</div>

<?php
/* ================= DELETE ================= */
if (isset($_POST['delete'])) {

    $id = $_POST['id'];

    $sql = "DELETE FROM blog WHERE b_id=$id";

    if ($conn->query($sql)) {
        echo "<script>window.location='Blog.php';</script>";
    } else {
        echo "<script>alert('Delete Failed');</script>";
    }
}

include_once("Footer.php");
?>