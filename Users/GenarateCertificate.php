<?php
session_start();
include_once("ProfileHeader.php");
include_once("../DB_Files/db.php");

// DEFAULT
$img = "";
$img_pdf = "";
$category = "";

// 🔹 STUDENT
$stu_email = $_SESSION['stu_email'];
$sql = "SELECT * FROM students WHERE stu_email='$stu_email'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $stuName = $row["stu_name"];
} else {
    die("Student not found");
}

// 🔥 GENERATE
if (isset($_POST["generate"])) {

    $category = $_POST["exam_name"] ?? $_GET["exam_name"] ?? '';

    // CERT IMAGE
    $sql_img = "SELECT * FROM certificate ORDER BY id DESC LIMIT 1";
    $res_img = $conn->query($sql_img);

    if ($res_img->num_rows > 0) {
        $row_img = $res_img->fetch_assoc();
        $path = "../Images/Certificate/" . $row_img['certificate'];

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if ($ext == "jpg" || $ext == "jpeg") {
            $image = imagecreatefromjpeg($path);
        } elseif ($ext == "png") {
            $image = imagecreatefrompng($path);
        } else {
            die("Unsupported image format");
        }
    } else {
        die("Certificate image not found!");
    }

    // FONT
    $font = "../fonts/geometric.otf";
    if (!file_exists($font)) {
        die("Font file not found!");
    }

    // COLORS
    $color = imagecolorallocate($image, 0, 134, 249);
    $color1 = imagecolorallocate($image, 64, 46, 14);

    // SAFE NAME
    $safeName = preg_replace('/[^A-Za-z0-9\-]/', '_', $stuName);
    $safeCategory = preg_replace('/[^A-Za-z0-9\-]/', '_', $category);

    // CENTER NAME
    $width = imagesx($image);
    $centerX = $width / 2;

    list($left, , $right) = imagettfbbox(80, 0, $font, $stuName);
    $text_width = $right - $left;
    $x = $centerX - ($text_width / 2);

    imagettftext($image, 80, 0, $x, 700, $color, $font, $stuName);

    // DATE
    imagettftext($image, 25, 0, 900, 1100, $color1, $font, "Date: " . date("Y-m-d"));

    // CATEGORY
    imagettftext($image, 30, 0, 750, 850, $color1, $font, $category . " Certification");

    // FOLDER
    if (!file_exists("Certificates")) {
        mkdir("Certificates", 0777, true);
    }

    // FILE PATH
    $img = "Certificates/$safeName-$safeCategory.jpg";
    $img_pdf = "Certificates/$safeName-$safeCategory.pdf";

    $_SESSION["pdf_path"] = $img_pdf;

    imagejpeg($image, $img);
    imagedestroy($image);

    // PDF
    require('fpdf.php');
    $pdf = new FPDF();
    $pdf->AddPage("L");
    $pdf->Image($img, 10, 10, 280, 190);
    $pdf->Output($img_pdf, "F");
}

// 🔥 EMAIL
use PHPMailer\PHPMailer\PHPMailer;

if (isset($_POST["email_btn"])) {

    if(!isset($_SESSION["pdf_path"]) || $_SESSION["pdf_path"] == ""){
        $msg = "<div class='alert alert-danger'>⚠ Generate certificate first!</div>";
    } else {

        $img_pdf = $_SESSION["pdf_path"];

        include('../vendor/autoload.php');

        $mail = new PHPMailer();

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'collegeofimperial@gmail.com';
        $mail->Password = 'Imperial1@@@';
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;

        $mail->setFrom('collegeofimperial@gmail.com', 'Imperial College');
        $mail->addAddress($_POST["email"]);

        $mail->addAttachment($img_pdf);

        $mail->isHTML(true);
        $mail->Subject = "Certificate";
        $mail->Body = "🎉 Your certificate is attached.";

        if ($mail->send()) {
            $msg = "<div class='alert alert-success'>Email Sent Successfully</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Email Failed</div>";
        }
    }
}
?>

<style>

/* PAGE */
.page-wrapper{
    min-height:100vh;
    padding-top:100px;
    background:linear-gradient(135deg,#fff5f5,#fffaf0);
    display:flex;
    justify-content:center;
    align-items:flex-start;
}

/* CARD */
.card-ui{
    width:95%;
    max-width:720px;
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    transition:0.3s;
}

.card-ui:hover{
    transform:translateY(-6px);
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}

/* TITLE */
.title-bar{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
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
    border:1px solid #ddd;
}

/* BUTTON */
.gradient-btn{
    background:linear-gradient(45deg,#ff3b3b,#ff7a00,#ffc107);
    border:none;
    color:white;
    padding:12px;
    border-radius:10px;
    font-weight:600;
    width:100%;
    transition:0.3s;
}

.gradient-btn:hover{
    transform:scale(1.05);
}

/* PREVIEW */
.preview-img{
    width:100%;
    border-radius:12px;
    margin-top:15px;
}

</style>

<div class="page-wrapper">

<div class="card-ui">

<div class="title-bar">🎓 Generate Certificate</div>

<form method="POST">

<input type="hidden" name="exam_name" value="<?php echo $_POST['exam_name'] ?? $_GET['exam_name'] ?? ''; ?>">

<!-- GENERATE -->
<button type="submit" name="generate" class="gradient-btn">
⚡ Generate Certificate
</button>

<!-- PREVIEW -->
<?php if ($img != "") { ?>
<img src="<?php echo $img; ?>" class="preview-img">
<?php } ?>

<br><br>

<!-- EMAIL -->
<input type="email" name="email" class="form-control" placeholder="Enter Email">

<br>

<!-- SEND -->
<button type="submit" name="email_btn" class="gradient-btn"
<?php if($img == "") echo "disabled"; ?>>
📩 Send PDF to Email
</button>

</form>

<br>

<?php if (isset($msg)) echo $msg; ?>

</div>

</div>