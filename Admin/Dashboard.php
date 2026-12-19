<?php
include_once("Header.php");
include_once("../DB_Files/db.php");

/* ================= COUNTS ================= */
$tot_course = $conn->query("SELECT * FROM course")->num_rows;
$tot_stu    = $conn->query("SELECT * FROM students")->num_rows;
$tot_sale   = $conn->query("SELECT * FROM courseorder")->num_rows;
?>
<?php include("back-button.php"); ?>

<style>

/* ================= BODY ================= */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#fff5f5,#fffaf0);
}

/* ================= NAV DOES NOT AFFECT CONTENT ================= */
.main-content{
    position:relative;
    padding:100px 20px 20px;
    margin:0 !important;     /* 🔥 REMOVE ALL SHIFT */
    width:100%;
    display:flex;
    justify-content:center;
}

/* ================= FIXED CENTER BLOCK ================= */
.container-box{
    width:100%;
    max-width:1100px;   /* 🔥 ALWAYS CENTER SAME WIDTH */
    margin:0 auto;
}

/* ================= 3 CARDS SAME LINE ================= */
.row{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:nowrap;   /* desktop: 1 line always */
}

.card-box{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 18px 50px rgba(0,0,0,0.12);
    text-align:center;
    transition:all 0.3s ease;
}
/* cards */
.row .card-box{
    width:100%;
    max-width:330px;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 18px 50px rgba(0,0,0,0.15);
    text-align:center;
    transition:0.3s;
}

/* hover */
.card-box:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}

/* title */
.card-title{
    background:linear-gradient(45deg,#ff3b3b,#ff9800,#ffc107);
    color:white;
    padding:12px;
    border-radius:10px;
    font-weight:bold;
    margin-bottom:15px;
}

/* button */
.btn-theme{
    display:inline-block;
    margin-top:10px;
    padding:8px 18px;
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    color:white;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s ease;
}

.btn-theme:hover{
    transform:scale(1.05);
}

/* ================= IMPORTANT: SIDEBAR WILL NOT SHIFT CONTENT ================= */
body.sidebar-open .main-content{
    margin-left:0 !important;
    transform:none !important;
}

.table{
    margin-bottom:0;
    background:white;
    border-radius:10px;
    overflow:hidden;
}

/* MOBILE */
@media(max-width:900px){
    .row{
        flex-wrap:wrap;
    }

    .row .card-box{
        max-width:100%;
    }
}

</style>
<!-- SIDEBAR BUTTON -->
<button class="sidebar-toggle" onclick="toggleSidebar()">☰ Menu</button>

<div class="sidebar" id="sidebar">
    <a href="Dashboard.php">🏠 Dashboard</a>
    <a href="Course.php">📚 Courses</a>
    <a href="Students.php">👨‍🎓 Students</a>
    <a href="Blog.php">📝 Blogs</a>
    <a href="Lectures.php">🎥 Lectures</a>
    <a href="SellReport.php">💰 Sales</a>
    <a href="AddCertificate.php">🎓 Certificate</a>
</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("active");
    document.body.classList.toggle("sidebar-open");
}
</script>

<!-- ================= DASHBOARD CONTENT ================= -->

<div class="main-content">

<div class="container-box">

<div class="row">

<!-- COURSES -->
<div class="col-lg-4 col-md-6 mb-4">
<div class="card-box text-center">
    <div class="card-title">📚 Courses</div>
    <h2><?php echo $tot_course; ?></h2>
    <a href="Course.php" class="btn-theme">View More</a>
</div>
</div>

<!-- STUDENTS -->
<div class="col-lg-4 col-md-6 mb-4">
<div class="card-box text-center">
    <div class="card-title">🎓 Students</div>
    <h2><?php echo $tot_stu; ?></h2>
    <a href="Students.php" class="btn-theme">View More</a>
</div>
</div>

<!-- SALES -->
<div class="col-lg-4 col-md-6 mb-4">
<div class="card-box text-center">
    <div class="card-title">💰 Sales</div>
    <h2><?php echo $tot_sale; ?></h2>
    <a href="SellReport.php" class="btn-theme">View More</a>
</div>
</div>

</div>

<!-- TABLE -->
<!-- ================= COURSE ORDERS CARD ================= -->
 
<!-- ================= COURSE ORDERS ================= -->
<div class="card-box mt-4">

    <div class="card-title">🧾 Course Orders</div>

    <div class="table-responsive mt-3">

    <?php
    $sql = "SELECT * FROM courseorder";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
    ?>

        <table class="table table-bordered text-center mb-0">

            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Student Email</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['order_id']; ?></td>
                    <td><?php echo $row['stu_email']; ?></td>
                </tr>
            <?php } ?>

            </tbody>

        </table>

    <?php } else { ?>

        <div class="alert alert-info text-center mb-0">
            ❌ No Orders Found
        </div>

    <?php } ?>

    </div>

</div>
<?php include_once("Footer.php"); ?>