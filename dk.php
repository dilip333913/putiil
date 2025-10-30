<?php
$mysqli = new mysqli("localhost","2407414","Bandhana@123456","db2407414");
if ($mysqli -> connect_errno) {
echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
exit();
}
?>