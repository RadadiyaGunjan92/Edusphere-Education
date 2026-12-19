<?php
include_once("ProfileHeader.php");
include_once("../DB_Files/db.php");

$stu_email=$_SESSION['stu_email'];

$sql="SELECT * FROM students WHERE stu_email='$stu_email'";
$result=$conn->query($sql);

if($result->num_rows==1){
    $row=$result->fetch_assoc();
    $stuId=$row['stu_id'];
    $stuName=$row['stu_name'];
    $stuOcc=$row['stu_occ'];
    $stuImg=$row['stu_img'];
}

if(isset($_REQUEST['updateStuNameBtn'])){
    if($_REQUEST['stuName']==""){
        $passmsg='<div class="alert alert-warning">All Field Required</div>';
    }else{

        $stuName=$_REQUEST["stuName"];
        $stuOcc=$_REQUEST["stuOcc"];

        $stu_image=$_FILES['stuImg']['name'];
        $stu_image_temp=$_FILES['stuImg']['tmp_name'];

        if($stu_image!=""){
            $img_folder='../Images/Student/'.$stu_image;
            move_uploaded_file($stu_image_temp,$img_folder);
        }else{
            $img_folder=$stuImg;
        }

        $sql="UPDATE students SET 
        stu_name='$stuName',
        stu_occ='$stuOcc',
        stu_img='$img_folder'
        WHERE stu_email='$stu_email'";

        if($conn->query($sql)==TRUE){
            $passmsg='<div class="alert alert-success">Updated Successfully</div>';
        }else{
            $passmsg='<div class="alert alert-danger">Update Failed</div>';
        }
    }
}
?>

<style>

/* ❌ BODY REMOVE (ProfileHeader handle kare che) */
/* ❌ NAVBAR REMOVE */
/* ❌ GLOBAL THEME REMOVE */

/* ================= ONLY PAGE DESIGN ================= */

.main-content{
    width:100%;
    display:flex;
    justify-content:center;
    padding:20px;
}

/* CARD */
.card-ui{
    width:90%;
    max-width:850px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    transition:0.3s;
}

/* HOVER */
.card-ui:hover{
    transform:translateY(-10px);
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}

/* GRID */
.flex-box{
    display:grid;
    grid-template-columns:1.2fr 1fr;
    gap:20px;
    align-items:center;
}

/* IMAGE */
.image-box{
    display:flex;
    justify-content:center;
    align-items:center;
}

.page-img{
    width:100%;
    max-width:300px;
}

/* TITLE */
.title-bar{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    padding:10px;
    border-radius:10px;
    font-weight:bold;
    margin-bottom:15px;
}

/* BUTTON */
.gradient-btn{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:10px 25px;
    border-radius:10px;
    font-weight:600;
    transition:0.3s;
}

.gradient-btn:hover{
    transform:scale(1.05);
}

/* INPUT */
.form-control{
    border-radius:8px;
}

/* MOBILE */
@media(max-width:768px){
    .flex-box{
        grid-template-columns:1fr;
    }

    .page-img{
        max-width:220px;
    }
}

</style>

<!-- ================= CONTENT ================= -->
<div class="main-content">

<div class="card-ui">

<div class="flex-box">

<!-- LEFT -->
<div>

<div class="title-bar">👤 Public Profile</div>

<form method="POST" enctype="multipart/form-data">

<?php if(isset($passmsg)) echo $passmsg; ?>

<label>Student ID</label>
<input type="text" class="form-control" value="<?php echo $stuId; ?>" readonly>

<br>

<label>Email</label>
<input type="email" class="form-control" value="<?php echo $stu_email; ?>" readonly>

<br>

<label>Name</label>
<input type="text" name="stuName" class="form-control" value="<?php echo $stuName; ?>">

<br>

<label>Occupation</label>
<input type="text" name="stuOcc" class="form-control" value="<?php echo $stuOcc; ?>">

<br>

<label>Image</label>
<input type="file" name="stuImg" class="form-control">

<br>

<button type="submit" name="updateStuNameBtn" class="gradient-btn">
    ✏️ Update Profile
</button>

</form>

</div>

<!-- RIGHT -->
<div class="image-box">
    <img src="../Images/studentdashboard/profile.svg" class="page-img">
</div>

</div>

</div>

</div>