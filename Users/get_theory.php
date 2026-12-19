<?php
include_once("../DB_Files/db.php");

$lesson_id = $_POST['lesson_id'];

$sql = "SELECT lesson_theory FROM lesson WHERE lesson_id='$lesson_id'";
$result = $conn->query($sql);

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    echo nl2br($row['lesson_theory']);
}
?>