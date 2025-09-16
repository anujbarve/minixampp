<?php
$mysqli = new mysqli("db", "user", "userpassword", "mydb");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
echo "✅ Connected to MySQL successfully!<br>";

phpinfo();
