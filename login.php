<?php
session_start();

$usersFile = "users.txt";
$login_error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$username = htmlspecialchars(trim($_POST['username']));
$password = $_POST['password'];

if (empty($username) || empty($password)) {
$login_error = "Username and password are required.";
} else {

if (file_exists($usersFile)) {
$found = false;
$lines = file($usersFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
list($name, $fileUsername, $hashedPassword) = explode("|", $line);
if ($fileUsername === $username && password_verify($password, $hashedPassword)) {
    $found = true;
$_SESSION['username'] = $username;
header("Location: welcome.php"); 
exit;
}
}
if (!$found) {
$login_error = "Invalid username or password.";
}
} else {
$login_error = "User database not found.";
}
}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login Result</title>
</head>
<body>
<?php
if ($login_error != "") {
echo "<p style='color:red;'>$login_error</p>";
echo "<a href='javascript:history.back()'>Go back</a>";
}
?>
</body>
</html>