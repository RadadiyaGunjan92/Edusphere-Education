<?php
session_start();
include_once("../../DB_Files/db.php");

$category = $_SESSION["exam_category"];

$res = mysqli_query($conn,"SELECT * FROM add_ques WHERE category='$category'");
echo mysqli_num_rows($res);
?>