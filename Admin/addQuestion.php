<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

$msg = "";
$row = [];
$category = "";

/* ================= INSERT QUESTION ================= */
if (isset($_POST['quesSubmitBtn'])) {

    if (
        empty($_POST['add_ques']) ||
        empty($_POST['ans1']) ||
        empty($_POST['ans2']) ||
        empty($_POST['ans3']) ||
        empty($_POST['ans4']) ||
        empty($_POST['correct_ans'])
    ) {
        $msg = '<div class="alert alert-warning text-center">⚠️ All Fields Required</div>';
    } else {

        $question = $_POST['add_ques'];
        $ans1 = $_POST['ans1'];
        $ans2 = $_POST['ans2'];
        $ans3 = $_POST['ans3'];
        $ans4 = $_POST['ans4'];
        $correct_ans = $_POST['correct_ans'];
        $category = $_POST['name'];

        $sql = "INSERT INTO add_ques 
        (question, option1, option2, option3, option4, answer, category)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $question, $ans1, $ans2, $ans3, $ans4, $correct_ans, $category);

        if ($stmt->execute()) {
            $msg = '<div class="alert alert-success text-center">✅ Question Added Successfully</div>';
        } else {
            $msg = '<div class="alert alert-danger text-center">❌ Error Adding Question</div>';
        }
    }
}

/* ================= FETCH CATEGORY ================= */
if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $stmt = $conn->prepare("SELECT * FROM exam_category WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $category = $row['exam_name'] ?? "";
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
}

.container-box{
    width:100%;
    max-width:1000px;
}

/* ================= CARD ================= */
.card-box{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 18px 50px rgba(0,0,0,0.15);
    transition:0.3s;
    margin-bottom:20px;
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
}

/* TABLE */
.table{
    margin-top:10px;
}

/* SIDEBAR SAFE */
body.sidebar-open .main-content{
    margin-left:0 !important;
}

</style>

<!-- ================= MAIN ================= -->
<div class="main-content">

<div class="container-box">

<!-- ================= FORM CARD ================= -->
<div class="card-box">

<div class="card-title">❓ Add Quiz Question</div>

<?php echo $msg; ?>

<form method="POST">

<!-- CATEGORY -->
<div class="mb-3">
<label>Exam Category</label>
<input type="text" name="name" class="form-control"
value="<?php echo $row['exam_name'] ?? ''; ?>" readonly>
</div>

<!-- QUESTION -->
<div class="mb-3">
<label>Question</label>
<input type="text" name="add_ques" class="form-control">
</div>

<!-- OPTIONS -->
<div class="mb-3"><label>Option 1</label>
<input type="text" name="ans1" class="form-control"></div>

<div class="mb-3"><label>Option 2</label>
<input type="text" name="ans2" class="form-control"></div>

<div class="mb-3"><label>Option 3</label>
<input type="text" name="ans3" class="form-control"></div>

<div class="mb-3"><label>Option 4</label>
<input type="text" name="ans4" class="form-control"></div>

<!-- ANSWER -->
<div class="mb-3">
<label>Correct Answer</label>
<input type="text" name="correct_ans" class="form-control">
</div>

<!-- BUTTON -->
<div class="text-center">
<button class="btn-theme" name="quesSubmitBtn">🚀 Submit</button>
<a href="AddQuizz.php" class="btn btn-secondary">Cancel</a>
</div>

</form>

</div>

<!-- ================= TABLE CARD ================= -->
<div class="card-box">

<div class="card-title">📋 Question List</div>

<?php
if (!empty($category)) {

    $stmt = $conn->prepare("SELECT * FROM add_ques WHERE LOWER(TRIM(category)) = LOWER(TRIM(?))");
    $stmt->bind_param("s", $category);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
?>

<table class="table table-bordered text-center">

<thead>
<tr>
<th>ID</th>
<th>Question</th>
<th>Opt1</th>
<th>Opt2</th>
<th>Opt3</th>
<th>Opt4</th>
</tr>
</thead>

<tbody>

<?php while ($q = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $q['q_id']; ?></td>
<td><?php echo $q['question']; ?></td>
<td><?php echo $q['option1']; ?></td>
<td><?php echo $q['option2']; ?></td>
<td><?php echo $q['option3']; ?></td>
<td><?php echo $q['option4']; ?></td>
</tr>
<?php } ?>

</tbody>
</table>

<?php
    } else {
        echo "<div class='alert alert-info text-center'>No Questions Found</div>";
    }
}
?>

</div>

</div>

</div>

<?php include_once("Footer.php"); ?>