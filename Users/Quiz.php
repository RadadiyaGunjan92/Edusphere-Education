<?php
include_once("ProfileHeader.php");
include_once("../DB_Files/db.php");
$category = $_SESSION["exam_category"];
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> 

<style>

/* ================= PAGE CENTER ================= */
.page-wrapper{
    min-height:100vh;
    padding-top:60px;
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
.card-ui{
    width:92%;
    max-width:800px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    transition:0.3s ease;
}

.card-ui:hover{
    transform:translateY(-6px);
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}

/* ================= HEADER ================= */
.quiz-header{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    padding:12px;
    border-radius:10px;
    color:white;
    text-align:center;
    margin-bottom:15px;
    font-weight:bold;
}

/* ================= QUIZ BOX ================= */
.quiz-box{
    background:white;
}

/* ================= COUNT ================= */
.question-count{
    text-align:right;
    margin-bottom:10px;
    font-weight:bold;
}

/* ================= BUTTON AREA ================= */
.quiz-controls{
    display:flex;
    justify-content:center;
    gap:15px;
    margin-top:25px;
}

/* ================= BUTTON ================= */
.quiz-btn{
    padding:10px 22px;
    border:none;
    border-radius:10px;
    font-weight:600;
    color:white;
    cursor:pointer;
    transition:0.3s;
}

/* PREVIOUS */
.btn-prev{
    background:#6c757d;
}

.btn-prev:hover{
    background:#495057;
}

/* NEXT */
.btn-next{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00);
}

.btn-next:hover{
    background:linear-gradient(45deg,#ff7a00,#ffc107);
}

/* DISABLED */
.quiz-btn:disabled{
    opacity:0.5;
    cursor:not-allowed;
}

/* MOBILE */
@media(max-width:768px){
    .card-ui{
        width:95%;
    }
}

</style>

<div class="page-wrapper">

<div class="main-content">

<div class="card-ui">

    <!-- HEADER INSIDE CARD -->
    <div class="quiz-header">
        📚 Category: <?php echo $category; ?> <br>
        ⏱ <span id="countdowntimer">00:00</span>
    </div>

    <!-- QUIZ BOX -->
    <div class="quiz-box">

        <div class="question-count">
            <span id="current_que">0</span> / <span id="total_que">0</span>
        </div>

        <div id="load_questions"></div>

        <!-- BUTTONS -->
        <div class="quiz-controls">

            <button class="quiz-btn btn-prev" id="prevBtn" onclick="load_previous()" disabled>
                ⬅ Previous
            </button>

            <button class="quiz-btn btn-next" onclick="load_next()">
                Next ➡
            </button>

        </div>

    </div>

</div>

</div>

</div>

<script>

/* TIMER */
setInterval(function() {
    timer();
},1000);

function timer() {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            if (xmlhttp.responseText <= "00:00:01") {
                window.location = "result.php";
            }
            document.getElementById("countdowntimer").innerHTML = xmlhttp.responseText;
        }
    };
    xmlhttp.open("GET", "forajax/load_timer.php", true);
    xmlhttp.send(null);
}

/* TOTAL */
function load_total_que() {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("total_que").innerHTML = xmlhttp.responseText;
        }
    };
    xmlhttp.open("GET", "forajax/load_total_que.php", true);
    xmlhttp.send(null);
}

var questionno = 1;
load_questions(questionno);

/* LOAD QUESTION */
function load_questions(qno) {

    document.getElementById("current_que").innerHTML = qno;

    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {

            if (xmlhttp.responseText == "over") {
                window.location = "result.php";
            } else {
                document.getElementById("load_questions").innerHTML = xmlhttp.responseText;
                load_total_que();
            }
        }
    };

    xmlhttp.open("GET", "forajax/load_questions.php?questionno=" + qno, true);
    xmlhttp.send(null);

    if(qno <= 1){
        document.getElementById("prevBtn").disabled = true;
    }else{
        document.getElementById("prevBtn").disabled = false;
    }
}

/* SAVE */
function radioclick(val, qno) {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.open("GET", "forajax/save_answer_in_answer.php?questionno=" + qno + "&value1=" + val, true);
    xmlhttp.send(null);
}

/* PREVIOUS */
function load_previous() {
    if(questionno > 1){
        questionno--;
        load_questions(questionno);
    }
}

/* NEXT */
function load_next() {

    var selected = document.querySelector('input[name="r1"]:checked');

    if(!selected){
        alert("Please select answer first!");
        return;
    }

    questionno++;
    load_questions(questionno);
}

/* DISABLE REFRESH */
window.onload = function() {
    document.onkeydown = function(e) {
        return (e.which || e.keyCode) != 116;
    };
}

</script>