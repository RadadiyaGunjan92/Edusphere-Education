<?php
session_start();
include_once("../../DB_Files/db.php");

// Get question number & category
$queno = $_GET["questionno"];
$category = $_SESSION["exam_category"];

// Previous selected answer (only if exists)
$ans = "";
if(isset($_SESSION["answer"][$queno])){
    $ans = $_SESSION["answer"][$queno];
}

// Fetch question
$res = mysqli_query($conn,"
SELECT * FROM add_ques 
WHERE category='$category' 
LIMIT ".($queno-1).",1
");

$count = mysqli_num_rows($res);

if($count == 0){
    echo "over";
    exit();
}

$row = mysqli_fetch_array($res);

// Data
$question_no = $queno;
$question = $row["question"];
$opt1 = $row["option1"];
$opt2 = $row["option2"];
$opt3 = $row["option3"];
$opt4 = $row["option4"];
?>

<!-- 🔥 STYLE -->
<style>
.question-box{
    margin-top:10px;
}

.question{
    font-size:20px;
    font-weight:600;
    margin-bottom:20px;
}

.option{
    display:block;
    background:#f1f5f9;
    padding:12px;
    border-radius:10px;
    margin-bottom:12px;
    cursor:pointer;
    transition:0.3s;
}

.option:hover{
    background:linear-gradient(45deg,#ff7a00,#ffc107);
    color:white;
}

.option input{
    margin-right:10px;
}
</style>

<!-- 🔥 QUESTION -->
<div class="question-box">

<div class="question">
    (<?php echo $question_no; ?>) <?php echo $question; ?>
</div>

<!-- 🔥 OPTIONS -->

<label class="option">
    <input type="radio" name="r1" value="<?php echo $opt1; ?>"
    onclick="radioclick(this.value,<?php echo $queno ?>)">
    <?php echo $opt1; ?>
</label>

<label class="option">
    <input type="radio" name="r1" value="<?php echo $opt2; ?>"
    onclick="radioclick(this.value,<?php echo $queno ?>)">
    <?php echo $opt2; ?>
</label>

<label class="option">
    <input type="radio" name="r1" value="<?php echo $opt3; ?>"
    onclick="radioclick(this.value,<?php echo $queno ?>)">
    <?php echo $opt3; ?>
</label>

<label class="option">
    <input type="radio" name="r1" value="<?php echo $opt4; ?>"
    onclick="radioclick(this.value,<?php echo $queno ?>)">
    <?php echo $opt4; ?>
</label>

</div>