<?php
include_once("ProfileHeader.php");
include_once("../DB_Files/db.php");

$stu_email=$_SESSION['stu_email'];
$sql="SELECT * FROM students WHERE stu_email='$stu_email'";
$result=$conn->query($sql);

if($result->num_rows==1){
    $row=$result->fetch_assoc();
    $stuId=$row["stu_id"];
}

if(isset($_REQUEST['submitFeedback'])){
    if($_REQUEST['f_content']==""){
        $passmsg='<div class="alert alert-warning">All Field Required</div>';
    }else{
        $fContent=$_REQUEST['f_content'];
        $sql="INSERT INTO feedback (f_content,stu_id) VALUES ('$fContent','$stuId')";
        if($conn->query($sql)==TRUE){
            $passmsg='<div class="alert alert-success">Feedback Submitted</div>';
        }else{
            $passmsg='<div class="alert alert-warning">Feedback Failed</div>';
        }
    }
}
?>

<style>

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
    max-width:700px;   /* 🔥 smaller for single form */
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    transition:0.3s;
}

.card-ui:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}

/* ================= SINGLE COLUMN ================= */
.flex-box{
    display:block;   /* 🔥 no grid */
}

/* ================= TITLE ================= */
.title-bar{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    padding:10px;
    border-radius:10px;
    text-align:center;
    font-weight:bold;
    margin-bottom:15px;
}

/* ================= FORM ================= */
.form-control{
    border-radius:10px;
    padding:10px;
    border:1px solid #ddd;
    transition:0.3s;
}

.form-control:focus{
    border-color:#ff7a00;
    box-shadow:0 0 8px rgba(255,122,0,0.2);
}

/* ================= BUTTON ================= */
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

</style>

<div class="page-wrapper">
<div class="main-content">
<div class="card-ui">

<div class="flex-box">

<div>

<div class="title-bar">💬 Feedback</div>

<form method="POST">

<?php if(isset($passmsg)) echo $passmsg; ?>

<label>Student ID</label>
<input type="text" class="form-control" value="<?php echo $stuId; ?>" readonly>

<br>

<label>Write Feedback</label>
<input type="text" name="f_content" class="form-control" placeholder="Enter your feedback">

<br>

<button type="submit" name="submitFeedback" class="gradient-btn">
💬 Submit Feedback
</button>

</form>

</div>

</div>

</div>
</div>
</div>