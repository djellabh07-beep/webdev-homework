<?php
// djellab hiba
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student page</title>
</head>
<body>

<h2>Student page</h2>
<p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>.</p>

</body>
</html>
