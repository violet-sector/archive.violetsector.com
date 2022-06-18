<?php
// Initialise a database object
$conn = new mysqli();

// Set numbers to be returned as int, not string
$conn->init();
$conn->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, true);

// Connect to the database	
$conn->real_connect('xxx', 'xxx', 'XXX', xxx);
if ($conn->connect_errno)
{
	die('Connect Error (' . $conn->connect_errno . ') '. $conn->connect_error);
}

// Set the charset for the connection
$conn->set_charset('utf8mb4') or die('Could not set charset');
?>
