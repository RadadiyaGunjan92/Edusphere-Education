<?php
include_once("ProfileHeader.php");
include_once("../DB_Files/db.php");
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<style>

/* ❌ REMOVE: body, navbar, brand-title, menu-btn override */

/* ================= PAGE WRAPPER ================= */
.page-wrapper{
    min-height:100vh;
    padding-top:110px;
}

/* ================= CENTER ================= */
.main-content{
    display:flex;
    justify-content:center;
    padding:20px;
}

/* ================= CARD ================= */
.card-ui{
    width:95%;
    max-width:1100px;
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

/* ================= GRID ================= */
.flex-box{
    display:grid;
    grid-template-columns:1.3fr 1fr;
    gap:25px;
    align-items:center;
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

/* ================= QUIZ BUTTON ================= */
.quiz-btn{
    width:100%;
    padding:15px;
    margin-bottom:12px;
    border-radius:12px;
    font-weight:bold;
    border:none;
    color:white;
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    transition:0.3s;
}

.quiz-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

/* ================= RESULT BUTTON ================= */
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

/* ================= IMAGE ================= */
.image-box{
    display:flex;
    justify-content:center;
    align-items:center;
}

.page-img{
    width:100%;
    max-width:320px;
}

/* ================= MOBILE ================= */
@media(max-width:768px){
    .flex-box{
        grid-template-columns:1fr;
    }

    .page-img{
        max-width:220px;
    }
}

</style>

<!-- ================= WRAPPER ================= -->
<div class="page-wrapper">

<div class="main-content">

<div class="card-ui">

<div class="flex-box">

<!-- LEFT -->
<div>

<div class="title-bar">📝 Quiz Categories</div>

<?php
$sql = "SELECT * FROM exam_category";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
?>

<input 
type="button"
class="quiz-btn"
value="<?php echo $row["exam_name"]; ?>"
onclick="set_exam_type_session('<?php echo $row["exam_name"]; ?>');">

<?php } ?>

<br>

<div class="text-center">
    <a href="OldResult.php">
        <button class="gradient-btn">📊 Show Result</button>
    </a>
</div>

</div>

<!-- RIGHT -->
<div class="image-box">
    <img src="../Images/studentdashboard/quiz.svg" class="page-img">
</div>

</div>

</div>

</div>

</div>

<script>
function set_exam_type_session(exam_category) {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            window.location = "Quiz.php";
        }
    };
    xmlhttp.open("GET", "forajax/set_exam_type_session.php?exam_category=" + exam_category, true);
    xmlhttp.send(null);
}
</script>