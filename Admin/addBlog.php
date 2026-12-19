<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";

/* ================= INSERT BLOG ================= */
if (isset($_REQUEST['blogSubmitBtn'])) {

    if (
        empty($_REQUEST['blog_title']) ||
        empty($_REQUEST['blog_desc']) ||
        empty($_REQUEST['blog_desc1']) ||
        empty($_REQUEST['blog_desc2']) ||
        empty($_REQUEST['blog_desc3'])
    ) {
        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';
    } else {

        $blog_title = mysqli_real_escape_string($conn, $_REQUEST['blog_title']);
        $blog_desc  = mysqli_real_escape_string($conn, $_REQUEST['blog_desc']);
        $blog_desc1 = mysqli_real_escape_string($conn, $_REQUEST['blog_desc1']);
        $blog_desc2 = mysqli_real_escape_string($conn, $_REQUEST['blog_desc2']);
        $blog_desc3 = mysqli_real_escape_string($conn, $_REQUEST['blog_desc3']);

        $blog_img = $_FILES['blog_img']['name'];
        $tmp = $_FILES['blog_img']['tmp_name'];

        $new_img_name = time() . "_" . $blog_img;
        $path = '../Images/Blog/' . $new_img_name;

        if (move_uploaded_file($tmp, $path)) {

            $sql = "INSERT INTO blog(b_title, b_dec, b_dec1, b_dec2, b_dec3, b_img)
                    VALUES ('$blog_title','$blog_desc','$blog_desc1','$blog_desc2','$blog_desc3','$path')";

            if ($conn->query($sql)) {
                echo "<script>alert('✅ Blog Added Successfully');window.location='Blog.php';</script>";
            } else {
                $msg = '<div class="alert alert-danger text-center">❌ Database Insert Failed</div>';
            }

        } else {
            $msg = '<div class="alert alert-warning text-center">❌ Image Upload Failed</div>';
        }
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

/* container */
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

<div class="card-title">📝 Add New Blog</div>

<?php if(isset($msg)) echo $msg; ?>

<form method="POST" enctype="multipart/form-data">

<!-- TITLE -->
<div class="mb-3">
<label>Blog Title</label>
<input type="text" name="blog_title" class="form-control" placeholder="Enter blog title">
</div>

<!-- DESC 1 -->
<div class="mb-3">
<label>Description 1</label>
<input type="text" name="blog_desc" class="form-control" placeholder="Enter description">
</div>

<!-- DESC 2 -->
<div class="mb-3">
<label>Description 2</label>
<input type="text" name="blog_desc1" class="form-control">
</div>

<!-- DESC 3 -->
<div class="mb-3">
<label>Description 3</label>
<input type="text" name="blog_desc2" class="form-control">
</div>

<!-- DESC 4 -->
<div class="mb-3">
<label>Description 4</label>
<input type="text" name="blog_desc3" class="form-control">
</div>

<!-- IMAGE -->
<div class="mb-4">
<label>Upload Blog Image</label>
<input type="file" name="blog_img" class="form-control">
</div>

<!-- BUTTONS -->
<div class="text-center mt-3">

<button class="btn-theme" name="blogSubmitBtn">
🚀 Submit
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