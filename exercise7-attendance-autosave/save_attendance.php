<?php
// Hiba Djellab
$session_id = intval($_POST["session_id"]);
$student_id = intval($_POST["student_id"]);
$present = intval($_POST["present"]);
$participated = intval($_POST["participated"]);

if ($participated == 1) {
    $present = 1;
}

$db = mysqli_connect("localhost", "root", "", "school") or die("Could not connect: " . mysqli_connect_error());

$query = "INSERT INTO attendance (session_id, student_id, present, participated)
          VALUES ($session_id, $student_id, $present, $participated)
          ON DUPLICATE KEY UPDATE present = $present, participated = $participated";

mysqli_query($db, $query) or die("Problem saving: " . mysqli_error($db));

echo "<p>Saved.</p>";
?>
