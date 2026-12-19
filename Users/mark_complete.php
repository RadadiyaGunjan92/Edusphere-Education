<?php
session_start();
include_once("../DB_Files/db.php");

$stu_email = $_SESSION['stu_email'];
$lesson_id = $_POST['lesson_id'];

mysqli_query($conn,"
INSERT INTO lesson_progress(stu_email, lesson_id, status)
VALUES('$stu_email','$lesson_id','completed')
ON DUPLICATE KEY UPDATE status='completed'
");
?>