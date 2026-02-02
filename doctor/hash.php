<?php
// password_generator.php
// Enter the password you want to hash
$password = "doctor1231"; // change this for each user

$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Original Password:</h2> $password <br>";
echo "<h2>Hashed Password:</h2> <code>$hash</code>";
?>
