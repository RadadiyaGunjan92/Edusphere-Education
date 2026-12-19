<?php

include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";

/* ================= UPDATE BLOG ================= */
if (isset($_POST['reqUpdate'])) {

    if (empty($_POST['blog_title']) || empty($_POST['blog_desc'])) {
        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';
    } else {

        $bid = $_POST['blog_id'];
        $btitle = $_POST['blog_title'];
        $bdesc = $_POST['blog_desc'];
        $bdesc1 = $_POST['blog_desc1'];
        $bdesc2 = $_POST['blog_desc2'];
        $bdesc3 = $_POST['blog_desc3'];

        $sql = "UPDATE blog SET 
                b_title='$btitle',
                b_dec='$bdesc',
                b_dec1='$bdesc1',
                b_dec2='$bdesc2',
                b_dec3='$bdesc3'
                WHERE b_id='$bid'";

        if ($conn->query($sql)) {
            echo "<script>alert('✅ Updated Successfully');window.location='Blog.php';</script>";
        } else {
            $msg = '<div class="alert alert-danger text-center">❌ Update Failed</div>';
        }
    }
}

/* ================= FETCH BLOG ================= */
$row = null;

if (isset($_GET['id']) || isset($_POST['id'])) {

    $id = $_GET['id'] ?? $_POST['id'];

    $sql = "SELECT * FROM blog WHERE b_id=$id";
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

/* ================= CENTER LAYOUT ================= */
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

/* BUTTON */
.btn-theme{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:10px 18px;
    border-radius:10px;
    font-weight:600;
    transition:0.3s;
}

.btn-theme:hover{
    transform:scale(1.05);
}

/* SAFE SIDEBAR FIX */
body.sidebar-open .main-content{
    margin-left:0 !important;
}

</style>

<!-- ================= MAIN ================= -->
<div class="main-content">

<div class="container-box">

<div class="card-box">

<div class="card-title">✏️ Edit Blog</div>

<?php if(isset($msg)) echo $msg; ?>

<form method="POST">

<!-- ID -->
<input type="hidden" name="blog_id" value="<?php echo $row['b_id'] ?? ''; ?>">

<!-- TITLE -->
<div class="mb-3">
<label>Blog Title</label>
<input type="text" name="blog_title" class="form-control"
value="<?php echo $row['b_title'] ?? ''; ?>">
</div>

<!-- DESC 1 -->
<div class="mb-3">
<label>Description 1</label>
<input type="text" name="blog_desc" class="form-control"
value="<?php echo $row['b_dec'] ?? ''; ?>">
</div>

<!-- DESC 2 -->
<div class="mb-3">
<label>Description 2</label>
<input type="text" name="blog_desc1" class="form-control"
value="<?php echo $row['b_dec1'] ?? ''; ?>">
</div>

<!-- DESC 3 -->
<div class="mb-3">
<label>Description 3</label>
<input type="text" name="blog_desc2" class="form-control"
value="<?php echo $row['b_dec2'] ?? ''; ?>">
</div>

<!-- DESC 4 -->
<div class="mb-3">
<label>Description 4</label>
<input type="text" name="blog_desc3" class="form-control"
value="<?php echo $row['b_dec3'] ?? ''; ?>">
</div>

<!-- IMAGE -->
<div class="mb-3 text-center">
<label>Blog Image</label><br>

<img src="<?php echo $row['b_img'] ?? ''; ?>"
style="width:260px;height:180px;border-radius:10px;object-fit:cover;"
class="shadow">
</div>

<!-- BUTTONS -->
<div class="text-center mt-3">

<button class="btn-theme" name="reqUpdate">
💾 Update
</button>

<a href="Blog.php" class="btn btn-secondary ms-2">
Cancel
</a>

</div>

</form>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>