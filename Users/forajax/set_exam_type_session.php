<?php
session_start();
include_once("../../DB_Files/db.php");

// GET category name from button
$exam_category = $_GET["exam_category"];

// FETCH EXACT DATA FROM DB
$res = mysqli_query($conn, "SELECT * FROM exam_category WHERE exam_name='$exam_category'");

if($row = mysqli_fetch_array($res)){

    // ✅ EXACT SAME NAME STORE (important)
    $_SESSION["exam_category"] = $row["exam_name"];

    // ✅ TIME STORE
    $_SESSION["exam_time"] = $row["exam_time"];

    // ✅ TIMER START
    $date = date("Y-m-d H:i:s");
    $_SESSION["end_time"] = date("Y-m-d H:i:s", strtotime($date."+".$row["exam_time"]." minutes"));

    $_SESSION["exam_start"] = "yes";

}else{
    echo "Invalid Category";
}

?>