<?php
// saidani cerine
if (!isset($_POST["username"]) || !isset($_POST["password"]) || $_POST["username"] == "" || $_POST["password"] == "") {
    echo "<p>Please fill in the username and the password.</p>";
    echo "<p><a href='login.php'>Back to the login page</a></p>";
    exit;
}

$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_connect_error());
mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));

$strUsername = mysqli_real_escape_string($dbLocalhost, $_POST["username"]);
$strPassword = $_POST["password"];

$dbRecords = mysqli_query($dbLocalhost, "SELECT * FROM user_account WHERE username='$strUsername'")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));

if (mysqli_num_rows($dbRecords) == 1) {
    $row = mysqli_fetch_assoc($dbRecords);

    if (password_verify($strPassword, $row["password"])) {
        session_start();
        session_regenerate_id(true);

        $_SESSION["user_id"] = $row["user_id"];
        $_SESSION["username"] = $row["username"];
        $_SESSION["role"] = $row["role"];

        if ($row["role"] == "student") {
            header("Location: student.php");
        } else if ($row["role"] == "prof") {
            header("Location: professor.php");
        } else {
            header("Location: admin.php");
        }
        exit;
    }
}

echo "<p>Incorrect username or password.</p>";
echo "<p><a href='login.php'>Back to the login page</a></p>";
?>
