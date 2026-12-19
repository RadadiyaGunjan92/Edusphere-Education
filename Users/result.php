<?php
session_start();
include_once("ProfileHeader.php");
include_once("../DB_Files/db.php");

// 🔥 GET DATA
$category = $_SESSION["exam_category"];
$stu_email = $_SESSION['stu_email'];

$correct = 0;

// FETCH QUESTIONS
$res = mysqli_query($conn,"SELECT * FROM add_ques WHERE category='$category'");

$i = 1;

while($row = mysqli_fetch_assoc($res)){

    $correct_answer = trim($row["answer"]);

    if(isset($_SESSION["answer"][$i])){
        $user_answer = trim($_SESSION["answer"][$i]);

        if($user_answer == $correct_answer){
            $correct++;
        }
    }

    $i++;
}

// CALCULATION
$total = $i - 1;
$wrong = $total - $correct;
$mark = ($total > 0) ? ($correct/$total)*100 : 0;

// PASS / FAIL
$status = ($mark >= 40) ? "PASS" : "FAIL";

// REMOVE OLD RECORD
mysqli_query($conn,"
DELETE FROM exam_result 
WHERE email='$stu_email' AND exam_type='$category'
");

// INSERT NEW RESULT
mysqli_query($conn,"
INSERT INTO exam_result(
    email,
    exam_type,
    total_question,
    correct_answer,
    wrong_answer,
    exam_time,
    mark
) VALUES(
    '$stu_email',
    '$category',
    '$total',
    '$correct',
    '$wrong',
    NOW(),
    '$mark'
)
");

// CLEAR SESSION
unset($_SESSION['answer']);
?>

<style>

/* ================= PAGE WRAPPER ================= */
.page-wrapper{
    min-height:100vh;
    padding-top:70px;
    background:linear-gradient(135deg,#fff5f5,#fffaf0);

    display:flex;
    justify-content:center;
    align-items:flex-start;
}

/* ================= MAIN ================= */
.main-content{
    width:100%;
    display:flex;
    justify-content:center;
}

/* ================= CARD ================= */
.result-card{
    width:90%;
    max-width:600px;

    background:white;
    padding:30px;

    border-radius:16px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);

    text-align:center;
    transition:0.3s;
}

/* 🔥 HOVER EFFECT */
.result-card:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}

/* ================= TITLE ================= */
.result-title{
    font-size:26px;
    font-weight:bold;

    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;

    padding:10px;
    border-radius:10px;
    margin-bottom:20px;
}

/* ================= TEXT ================= */
.result-box{
    margin:10px 0;
    font-size:18px;
}

.correct{color:#28a745;}
.wrong{color:#dc3545;}
.total{color:#0d6efd;}
.mark{color:#ff9800; font-size:22px; font-weight:bold;}

.pass{color:green; font-weight:bold;}
.fail{color:red; font-weight:bold;}

/* ================= BUTTON ================= */
.gradient-btn{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:10px 25px;
    border-radius:10px;
    font-weight:600;
    margin-top:15px;
    transition:0.3s;
}

.gradient-btn:hover{
    transform:scale(1.05);
}

/* ================= MOBILE ================= */
@media(max-width:768px){
    .result-card{
        width:95%;
    }
}

</style>

<div class="page-wrapper">

<div class="main-content">

<div class="result-card">

    <div class="result-title">🎯 Quiz Result</div>

    <div class="result-box total">
        Total Questions: <?php echo $total; ?>
    </div>

    <div class="result-box correct">
        ✅ Correct: <?php echo $correct; ?>
    </div>

    <div class="result-box wrong">
        ❌ Wrong: <?php echo $wrong; ?>
    </div>

    <div class="result-box mark">
        ⭐ Marks: <?php echo round($mark,2); ?>%
    </div>

    <div class="result-box">
        Status: 
        <span class="<?php echo ($status=="PASS")?'pass':'fail'; ?>">
            <?php echo $status; ?>
        </span>
    </div>

    <?php if($status=="PASS"){ ?>
        <a href="getCertificate.php">
            <button class="gradient-btn">🎓 Get Certificate</button>
        </a>
    <?php } ?>

    <br>

    <a href="EnrollQuiz.php">
        <button class="gradient-btn">🔁 Back to Quiz</button>
    </a>

</div>

</div>

</div>