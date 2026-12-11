<?php
// djellab hiba
session_start();

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: login.php");
    exit;
}

// Saidani Cerine
if ($_SESSION["role"] != "prof") {
    if ($_SESSION["role"] == "student") {
        header("Location: student.php");
    } else {
        header("Location: admin.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Professor session page</title>
</head>
<body>

<h2>Session management</h2>
<p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>.</p>

</body>
</html>
